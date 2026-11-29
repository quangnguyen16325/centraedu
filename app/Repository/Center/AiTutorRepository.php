<?php

namespace App\Repository\Center;

use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AiTutorRepository
{
    /**
     * Get enrolled classes for a student.
     *
     * @param string $masv
     *
     * @return Collection
     */
    public function getStudentClasses(string $masv): Collection
    {
        return DB::table('table_center_sv_lophocphan as svl')
            ->join('table_center_lophocphan as lhp', 'lhp.id', '=', 'svl.center_lhp_id')
            ->where('svl.masv', $masv)
            ->where('svl.trang_thai', 1)
            ->whereNull('lhp.deleted_at')
            ->select(
                'lhp.id',
                'lhp.ma_lop',
                'lhp.ten_lop',
                'lhp.program_id',
                'lhp.khoa_hoc_id',
                'lhp.mo_ta'
            )
            ->orderBy('lhp.id')
            ->get();
    }

    /**
     * Get a single class by ID if the student is enrolled.
     *
     * @param string $masv
     * @param int $classId
     *
     * @return object|null
     */
    public function findStudentClass(string $masv, int $classId): ?object
    {
        return DB::table('table_center_sv_lophocphan as svl')
            ->join('table_center_lophocphan as lhp', 'lhp.id', '=', 'svl.center_lhp_id')
            ->where('svl.masv', $masv)
            ->where('svl.center_lhp_id', $classId)
            ->where('svl.trang_thai', 1)
            ->whereNull('lhp.deleted_at')
            ->select(
                'lhp.id',
                'lhp.ma_lop',
                'lhp.ten_lop',
                'lhp.program_id',
                'lhp.khoa_hoc_id',
                'lhp.mo_ta'
            )
            ->first();
    }

    /**
     * Get PDF materials linked to a class via online sessions or its program.
     *
     * @param int $classId
     * @param int|null $programId
     *
     * @return Collection
     */
    public function getMaterialsForClass(int $classId, ?int $programId = null): Collection
    {
        $sessionMaterialIds = DB::table('table_center_online_session_materials as sm')
            ->join('table_center_online_session as s', 's.id', '=', 'sm.online_session_id')
            ->where('s.center_lhp_id', $classId)
            ->where('sm.source_type', 'tailieu')
            ->pluck('sm.source_id')
            ->map(static fn ($id): int => (int)$id)
            ->all();

        $query = DB::table('table_center_tailieu')
            ->where(function ($q) use ($sessionMaterialIds, $programId) {
                $hasCondition = false;

                if (!empty($sessionMaterialIds)) {
                    $q->whereIn('id', $sessionMaterialIds);
                    $hasCondition = true;
                }

                if ($programId && $programId > 0) {
                    if ($hasCondition) {
                        $q->orWhere('program_id', $programId);
                    } else {
                        $q->where('program_id', $programId);
                    }
                    $hasCondition = true;
                }

                if (!$hasCondition) {
                    $q->whereRaw('1 = 0');
                }
            })
            ->where(function ($q) {
                $q->where('loai', 'pdf')
                    ->orWhere('file_name', 'like', '%.pdf')
                    ->orWhere('file_path', 'like', '%.pdf');
            })
            ->orderBy('id');

        return $query->get();
    }

    /**
     * Get all PDF documents in the material library.
     *
     * @return Collection
     */
    public function getAllPdfMaterials(): Collection
    {
        return DB::table('table_center_tailieu as t')
            ->leftJoin('table_center_program as p', 'p.id', '=', 't.program_id')
            ->where(function ($q) {
                $q->where('t.loai', 'pdf')
                    ->orWhere('t.file_name', 'like', '%.pdf')
                    ->orWhere('t.file_path', 'like', '%.pdf');
            })
            ->select(
                't.*',
                'p.ten as program_name'
            )
            ->orderByDesc('t.id')
            ->get();
    }

    /**
     * Find a PDF material by ID.
     *
     * @param int $tailieuId
     *
     * @return object|null
     */
    public function findMaterialById(int $tailieuId): ?object
    {
        return DB::table('table_center_tailieu')->where('id', $tailieuId)->first();
    }

    /**
     * Get chunk counts grouped by tailieu_id.
     *
     * @param array $tailieuIds
     *
     * @return array
     */
    public function getChunkCountsByMaterialIds(array $tailieuIds = []): array
    {
        $query = DB::table('table_center_ai_document_chunks')
            ->select('tailieu_id', DB::raw('COUNT(*) as total'), DB::raw('MAX(updated_at) as last_indexed_at'))
            ->groupBy('tailieu_id');

        if (!empty($tailieuIds)) {
            $query->whereIn('tailieu_id', $tailieuIds);
        }

        $result = [];

        foreach ($query->get() as $row) {
            $result[(int)$row->tailieu_id] = [
                'count' => (int)$row->total,
                'last_indexed_at' => $row->last_indexed_at,
            ];
        }

        return $result;
    }

    /**
     * Replace all indexed chunks for a document.
     *
     * @param int $tailieuId
     * @param array $chunks
     *
     * @return int
     */
    public function replaceDocumentChunks(int $tailieuId, array $chunks): int
    {
        return DB::transaction(static function () use ($tailieuId, $chunks): int {
            DB::table('table_center_ai_document_chunks')
                ->where('tailieu_id', $tailieuId)
                ->delete();

            if (empty($chunks)) {
                return 0;
            }

            DB::table('table_center_ai_document_chunks')->insert($chunks);

            return count($chunks);
        });
    }

    /**
     * Fetch indexed chunks for the given material IDs.
     *
     * @param array $tailieuIds
     *
     * @return Collection
     */
    public function getChunksByMaterialIds(array $tailieuIds): Collection
    {
        if (empty($tailieuIds)) {
            return collect();
        }

        return DB::table('table_center_ai_document_chunks')
            ->whereIn('tailieu_id', $tailieuIds)
            ->orderBy('tailieu_id')
            ->orderBy('chunk_index')
            ->get();
    }

    /**
     * Get student AI conversations ordered by latest activity.
     *
     * @param string $masv
     * @param int|null $classId
     * @param int $limit
     *
     * @return Collection
     */
    public function getConversations(string $masv, ?int $classId = null, int $limit = 20): Collection
    {
        $query = DB::table('table_center_ai_conversations')
            ->where('masv', $masv);

        if ($classId && $classId > 0) {
            $query->where('center_lhp_id', $classId);
        }

        return $query->orderByDesc('updated_at')->limit($limit)->get();
    }

    /**
     * Find a student conversation by ID.
     *
     * @param int $conversationId
     * @param string $masv
     *
     * @return object|null
     */
    public function findConversation(int $conversationId, string $masv): ?object
    {
        return DB::table('table_center_ai_conversations')
            ->where('id', $conversationId)
            ->where('masv', $masv)
            ->first();
    }

    /**
     * Create a new conversation.
     *
     * @param string $masv
     * @param int|null $classId
     * @param string $title
     *
     * @return object
     */
    public function createConversation(string $masv, ?int $classId, string $title): object
    {
        $now = Carbon::now();
        $id = (int)DB::table('table_center_ai_conversations')->insertGetId([
            'masv' => $masv,
            'center_lhp_id' => $classId,
            'title' => $title,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        return (object)[
            'id' => $id,
            'masv' => $masv,
            'center_lhp_id' => $classId,
            'title' => $title,
            'created_at' => $now,
            'updated_at' => $now,
        ];
    }

    /**
     * Update conversation title and updated_at timestamp.
     *
     * @param int $conversationId
     * @param string|null $title
     *
     * @return void
     */
    public function touchConversation(int $conversationId, ?string $title = null): void
    {
        $payload = ['updated_at' => Carbon::now()];

        if (null !== $title && '' !== $title) {
            $payload['title'] = $title;
        }

        DB::table('table_center_ai_conversations')
            ->where('id', $conversationId)
            ->update($payload);
    }

    /**
     * Delete a conversation and its messages.
     *
     * @param int $conversationId
     * @param string $masv
     *
     * @return bool
     */
    public function deleteConversation(int $conversationId, string $masv): bool
    {
        $conversation = $this->findConversation($conversationId, $masv);

        if (!$conversation) {
            return false;
        }

        DB::transaction(static function () use ($conversationId): void {
            DB::table('table_center_ai_messages')
                ->where('conversation_id', $conversationId)
                ->delete();
            DB::table('table_center_ai_conversations')
                ->where('id', $conversationId)
                ->delete();
        });

        return true;
    }

    /**
     * Get messages for a conversation.
     *
     * @param int $conversationId
     * @param int $limit
     *
     * @return Collection
     */
    public function getMessages(int $conversationId, int $limit = 60): Collection
    {
        return DB::table('table_center_ai_messages')
            ->where('conversation_id', $conversationId)
            ->orderBy('id')
            ->limit($limit)
            ->get();
    }

    /**
     * Insert a message into a conversation.
     *
     * @param int $conversationId
     * @param string $role
     * @param string $content
     * @param array|null $citations
     * @param string|null $provider
     * @param string|null $model
     * @param int|null $latencyMs
     *
     * @return object
     */
    public function addMessage(
        int $conversationId,
        string $role,
        string $content,
        ?array $citations = null,
        ?string $provider = null,
        ?string $model = null,
        ?int $latencyMs = null
    ): object {
        $now = Carbon::now();
        $id = (int)DB::table('table_center_ai_messages')->insertGetId([
            'conversation_id' => $conversationId,
            'role' => $role,
            'content' => $content,
            'citations_json' => null !== $citations ? json_encode($citations, JSON_UNESCAPED_UNICODE) : null,
            'provider_used' => $provider,
            'model_used' => $model,
            'latency_ms' => $latencyMs,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        return (object)[
            'id' => $id,
            'conversation_id' => $conversationId,
            'role' => $role,
            'content' => $content,
            'citations' => $citations ?? [],
            'provider_used' => $provider,
            'model_used' => $model,
            'latency_ms' => $latencyMs,
            'created_at' => $now->format('H:i d/m'),
        ];
    }

    /**
     * Get a student's quiz attempt along with quiz and class info.
     *
     * @param int $attemptId
     * @param string $masv
     *
     * @return object|null
     */
    public function getQuizAttemptContext(int $attemptId, string $masv): ?object
    {
        return DB::table('table_center_quiz_attempt as a')
            ->join('table_center_quiz as q', 'q.id', '=', 'a.quiz_id')
            ->leftJoin('table_center_lophocphan as lhp', 'lhp.id', '=', 'q.center_lhp_id')
            ->where('a.id', $attemptId)
            ->where('a.masv', $masv)
            ->select(
                'a.*',
                'q.title as quiz_title',
                'q.description as quiz_description',
                'q.total_score as quiz_total_score',
                'q.center_lhp_id',
                'q.publish_grade',
                'lhp.ten_lop',
                'lhp.program_id'
            )
            ->first();
    }

    /**
     * Get all questions and answers for a quiz.
     *
     * @param int $quizId
     *
     * @return Collection
     */
    public function getQuizQuestionsWithAnswers(int $quizId): Collection
    {
        $questions = DB::table('table_center_quiz_question')
            ->where('quiz_id', $quizId)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $questionIds = $questions->pluck('id')->all();
        $answersByQuestion = collect();

        if (!empty($questionIds)) {
            $answersByQuestion = DB::table('table_center_quiz_answer')
                ->whereIn('question_id', $questionIds)
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get()
                ->groupBy('question_id');
        }

        foreach ($questions as $question) {
            $question->answers = $answersByQuestion->get($question->id, collect());
        }

        return $questions;
    }

    /**
     * Find cached AI quiz analysis by attempt ID.
     *
     * @param int $attemptId
     *
     * @return object|null
     */
    public function findQuizAnalysis(int $attemptId): ?object
    {
        return DB::table('table_center_ai_quiz_analyses')
            ->where('attempt_id', $attemptId)
            ->first();
    }

    /**
     * Save or update AI quiz analysis for an attempt.
     *
     * @param array $data
     *
     * @return object
     */
    public function upsertQuizAnalysis(array $data): object
    {
        $now = Carbon::now();
        $existing = $this->findQuizAnalysis((int)$data['attempt_id']);

        $payload = [
            'quiz_id' => $data['quiz_id'],
            'masv' => $data['masv'],
            'wrong_count' => $data['wrong_count'],
            'total_questions' => $data['total_questions'],
            'summary_markdown' => $data['summary_markdown'],
            'weak_topics_json' => json_encode($data['weak_topics'] ?? [], JSON_UNESCAPED_UNICODE),
            'question_feedback_json' => json_encode($data['question_feedback'] ?? [], JSON_UNESCAPED_UNICODE),
            'recommended_docs_json' => json_encode($data['recommended_docs'] ?? [], JSON_UNESCAPED_UNICODE),
            'provider_used' => $data['provider_used'] ?? null,
            'model_used' => $data['model_used'] ?? null,
            'regeneration_count' => (int)($data['regeneration_count'] ?? 0),
            'updated_at' => $now,
        ];

        if ($existing) {
            DB::table('table_center_ai_quiz_analyses')
                ->where('attempt_id', (int)$data['attempt_id'])
                ->update($payload);
        } else {
            $payload['attempt_id'] = (int)$data['attempt_id'];
            $payload['created_at'] = $now;
            DB::table('table_center_ai_quiz_analyses')->insert($payload);
        }

        return $this->findQuizAnalysis((int)$data['attempt_id']);
    }

    /**
     * Get AI settings from table_settings.
     *
     * @return array
     */
    public function getAiSettings(): array
    {
        if (!Schema::hasTable('table_settings')) {
            return [];
        }

        return DB::table('table_settings')
            ->whereIn('key', ['ai.provider', 'ai.api_key', 'ai.model', 'ai.base_url'])
            ->pluck('value', 'key')
            ->all();
    }

    /**
     * Persist AI settings into table_settings.
     *
     * @param array $settings
     *
     * @return void
     */
    public function saveAiSettings(array $settings): void
    {
        if (!Schema::hasTable('table_settings')) {
            return;
        }

        $now = Carbon::now();
        $labels = [
            'ai.provider' => 'Nhà cung cấp LLM AI',
            'ai.api_key' => 'AI API Key',
            'ai.model' => 'Tên mô hình AI',
            'ai.base_url' => 'API Base URL tùy chỉnh',
        ];

        foreach ($settings as $key => $value) {
            if (!isset($labels[$key])) {
                continue;
            }

            DB::table('table_settings')->updateOrInsert(
                ['key' => $key],
                [
                    'value' => (string)$value,
                    'label' => $labels[$key],
                    'group' => 'ai',
                    'updated_at' => $now,
                ]
            );
        }
    }

    /**
     * Get overall AI usage & knowledge base statistics for Admin dashboard.
     *
     * @return array
     */
    public function getAdminDashboardStats(): array
    {
        $indexedDocs = (int)DB::table('table_center_ai_document_chunks')
            ->distinct('tailieu_id')
            ->count('tailieu_id');
        $totalChunks = (int)DB::table('table_center_ai_document_chunks')->count();
        $totalQuestionsAsked = (int)DB::table('table_center_ai_messages')
            ->where('role', 'user')
            ->count();
        $totalQuizAnalyses = (int)DB::table('table_center_ai_quiz_analyses')->count();

        return [
            'indexed_docs' => $indexedDocs,
            'total_chunks' => $totalChunks,
            'total_questions' => $totalQuestionsAsked,
            'total_quiz_analyses' => $totalQuizAnalyses,
        ];
    }
}
