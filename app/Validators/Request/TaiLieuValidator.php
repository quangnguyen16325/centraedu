<?php

namespace App\Validators\Request;

use App\Constants\TaiLieuConstants;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class TaiLieuValidator
{
    /**
     * Validate payload for document upload.
     *
     * @param array|Request $input
     *
     * @throws ValidationException
     *
     * @return array
     */
    public function validateUpload(array|Request $input): array
    {
        $data = $input instanceof Request ? $input->all() : $input;
        $attachMethod = $data['attach_method'] ?? 'file';
        $type = $data['loai'] ?? '';
        $vocabularyText = TaiLieuConstants::TYPE_VOCABULARY === $type
            && 'content' === $attachMethod
            && 'text' === ($data['vocabulary_input_mode'] ?? 'table');
        $vocabularyOriginalFile = TaiLieuConstants::TYPE_VOCABULARY === $type
            && 'file' === $attachMethod
            && 'original' === ($data['vocabulary_file_mode'] ?? 'table');
        if (TaiLieuConstants::TYPE_VOCABULARY === $type && 'url' !== $attachMethod && !$vocabularyText && !$vocabularyOriginalFile) {
            $data['vocabulary'] = json_decode((string)($data['vocabulary_json'] ?? ''), true);
        }
        $noFileTypes = array_merge(TaiLieuConstants::CONTENT_TYPES, TaiLieuConstants::LINK_TYPES);

        if (TaiLieuConstants::TYPE_DIALOGUE === $type) {
            $rules = [
                'ten' => 'required|string|max:255',
                'loai' => 'required|string|max:50',
                'attach_method' => 'required|in:file,url,content',
                'mo_ta' => 'nullable|string|max:2000',
                'category_id' => 'nullable|integer',
                'monhoc_id' => 'nullable|integer',
                'program_id' => 'nullable|integer',
                'is_public' => 'nullable|integer',
            ];

            if ('content' === $attachMethod) {
                $rules['content_text'] = 'required|string|max:65535';
                $rules['file'] = 'nullable|file|max:204800';
            } elseif ('url' === $attachMethod) {
                $rules['url'] = 'required|url|max:1000';
                $rules['content_text'] = 'nullable|string|max:65535';
            } else {
                $rules['file'] = 'required|file|max:204800';
                $rules['content_text'] = 'nullable|string|max:65535';
            }
        } elseif ('url' === $attachMethod || 'content' === $attachMethod || in_array($type, $noFileTypes)) {
            $rules = [
                'ten' => 'required|string|max:255',
                'loai' => 'required|string|max:50',
                'url' => 'nullable|string|max:1000',
                'link' => 'nullable|string|max:1000',
            ];
            if (TaiLieuConstants::TYPE_FLASHCARD === $type) {
                $rules['attach_method'] = 'required|in:file,url,content';
                if ('url' === $attachMethod) {
                    $rules['url'] = 'required|url|max:1000';
                } else {
                    $rules['flashcards'] = 'required|array|min:1|max:200';
                    $rules['flashcards.*.front'] = 'required|string|max:2000';
                    $rules['flashcards.*.back'] = 'required|string|max:2000';
                }
            } elseif (TaiLieuConstants::TYPE_VOCABULARY === $type) {
                $rules['attach_method'] = 'required|in:file,url,content';
                $rules['vocabulary_input_mode'] = 'nullable|in:table,text';
                $rules['vocabulary_file_mode'] = 'nullable|in:table,original';
                $rules['mo_ta'] = 'nullable|string|max:2000';
                $rules['category_id'] = 'nullable|integer';
                $rules['monhoc_id'] = 'nullable|integer';
                $rules['program_id'] = 'nullable|integer';
                $rules['is_public'] = 'nullable|integer';
                if ('url' === $attachMethod) {
                    $rules['url'] = 'required|url|max:1000';
                } elseif ($vocabularyText) {
                    $rules['content_text'] = 'required|string|max:65535';
                } elseif ($vocabularyOriginalFile) {
                    $rules['file'] = 'required|file|max:204800';
                } else {
                    $rules['vocabulary'] = 'required|array|min:1|max:500';
                    foreach (['term', 'reading', 'meaning', 'example', 'translation'] as $field) {
                        $rules['vocabulary.*.' . $field] = 'nullable|string|max:2000';
                    }
                }
            }
        } else {
            $fileRules = 'required|file|max:204800';

            if ('curriculum_material' === ($data['upload_context'] ?? '')) {
                $fileRules = 'required|file|max:51200|mimes:doc,docx,pdf,xls,xlsx,zip';
            }

            $rules = [
                'ten' => 'required|string|max:255',
                'loai' => 'nullable|string|max:50',
                'file' => $fileRules,
            ];
        }

        $validator = Validator::make($data, $rules, $this->messages(), $this->attributes());

        return $validator->validate();
    }

    /**
     * Validate payload for updating document info.
     *
     * @param array|Request $input
     *
     * @throws ValidationException
     *
     * @return array
     */
    public function validateUpdate(array|Request $input): array
    {
        $data = $input instanceof Request ? $input->all() : $input;
        $vocabularyText = TaiLieuConstants::TYPE_VOCABULARY === ($data['loai'] ?? '')
            && 'content' === ($data['attach_method'] ?? '')
            && 'text' === ($data['vocabulary_input_mode'] ?? 'table');
        $vocabularyOriginalFile = TaiLieuConstants::TYPE_VOCABULARY === ($data['loai'] ?? '')
            && 'file' === ($data['attach_method'] ?? '')
            && 'original' === ($data['vocabulary_file_mode'] ?? 'table');
        if (TaiLieuConstants::TYPE_VOCABULARY === ($data['loai'] ?? '') && 'url' !== ($data['attach_method'] ?? '') && !$vocabularyText && !$vocabularyOriginalFile) {
            $data['vocabulary'] = json_decode((string)($data['vocabulary_json'] ?? ''), true);
        }

        $rules = [
            'ten' => 'required|string|max:255',
            'loai' => 'required|string|max:50',
            'mo_ta' => 'nullable|string|max:2000',
            'file' => 'nullable|file|max:204800',
            'url' => 'nullable|string|max:1000',
            'link' => 'nullable|string|max:1000',
            'attach_method' => 'nullable|string|max:20',
            'category_id' => 'nullable|integer',
            'monhoc_id' => 'nullable|integer',
            'program_id' => 'nullable|integer',
            'is_public' => 'nullable|integer',
            'payload' => 'nullable',
            'content_text' => 'nullable|string',
        ];
        if (TaiLieuConstants::TYPE_FLASHCARD === ($data['loai'] ?? '')) {
            $rules['attach_method'] = 'required|in:file,url,content';
            if ('url' === ($data['attach_method'] ?? '')) {
                $rules['url'] = 'required|url|max:1000';
            } else {
                $rules['flashcards'] = 'required|array|min:1|max:200';
                $rules['flashcards.*.front'] = 'required|string|max:2000';
                $rules['flashcards.*.back'] = 'required|string|max:2000';
            }
        } elseif (TaiLieuConstants::TYPE_VOCABULARY === ($data['loai'] ?? '')) {
            $rules['attach_method'] = 'required|in:file,url,content';
            $rules['vocabulary_input_mode'] = 'nullable|in:table,text';
            $rules['vocabulary_file_mode'] = 'nullable|in:table,original';
            if ('url' === ($data['attach_method'] ?? '')) {
                $rules['url'] = 'required|url|max:1000';
            } elseif ($vocabularyText) {
                $rules['content_text'] = 'required|string|max:65535';
            } elseif ($vocabularyOriginalFile) {
                $rules['file'] = 'nullable|file|max:204800';
            } else {
                $rules['vocabulary'] = 'required|array|min:1|max:500';
                foreach (['term', 'reading', 'meaning', 'example', 'translation'] as $field) {
                    $rules['vocabulary.*.' . $field] = 'nullable|string|max:2000';
                }
            }
        } elseif (TaiLieuConstants::TYPE_DIALOGUE === ($data['loai'] ?? '')) {
            $rules['attach_method'] = 'required|in:file,url,content';
            if ('content' === ($data['attach_method'] ?? '')) {
                $rules['content_text'] = 'required|string|max:65535';
            } elseif ('url' === ($data['attach_method'] ?? '')) {
                $rules['url'] = 'required|url|max:1000';
                $rules['content_text'] = 'nullable|string|max:65535';
            } else {
                $rules['content_text'] = 'nullable|string|max:65535';
            }
        }

        $validator = Validator::make($data, $rules, $this->messages(), $this->attributes());

        return $validator->validate();
    }

    /**
     * Vietnamese validation messages for document fields.
     *
     * @return array
     */
    private function messages(): array
    {
        return [
            'ten.required' => 'Vui lòng nhập tên tài liệu.',
            'ten.max' => 'Tên tài liệu không được vượt quá 255 ký tự.',
            'loai.required' => 'Vui lòng chọn loại tài liệu.',
            'loai.max' => 'Loại tài liệu không hợp lệ.',
            'file.required' => 'Vui lòng chọn tệp tài liệu.',
            'file.file' => 'Tệp tải lên không hợp lệ.',
            'file.uploaded' => 'Tệp vượt quá giới hạn tải lên của máy chủ. Vui lòng chọn file nhỏ hơn.',
            'file.max' => 'Tệp tài liệu không được vượt quá 200 MB.',
            'file.mimes' => 'Tệp giáo trình chỉ chấp nhận định dạng DOCX, DOC, PDF, XLS, XLSX hoặc ZIP.',
            'mo_ta.max' => 'Mô tả không được vượt quá 2000 ký tự.',
            'url.max' => 'Đường dẫn không được vượt quá 1000 ký tự.',
            'link.max' => 'Đường dẫn không được vượt quá 1000 ký tự.',
        ];
    }

    /**
     * Vietnamese attribute names for fallback validation messages.
     *
     * @return array
     */
    private function attributes(): array
    {
        return [
            'ten' => 'tên tài liệu',
            'loai' => 'loại tài liệu',
            'file' => 'tệp tài liệu',
            'mo_ta' => 'mô tả',
            'url' => 'đường dẫn',
            'link' => 'đường dẫn',
        ];
    }
}
