<?php

namespace App\Services\Center;

use App\Repository\Center\CenterClassRepository;
use Throwable;

class ClassCurriculumProgramSyncService
{
    private const ITEM_LIST_KEYS = ['comps', 'items'];

    public function __construct(
        private readonly CenterClassRepository $classRepository
    ) {
    }

    /**
     * Push program curriculum changes into classes that keep their own curriculum copy.
     *
     * @param int $programId
     *
     * @return int
     */
    public function syncProgram(int $programId): int
    {
        $classIds = $this->classRepository->getClassIdsWithCurriculumOverrideForProgram($programId);

        if (empty($classIds)) {
            return 0;
        }

        $liveSubjects = collect($this->classRepository->getProgramSubjectSessions([$programId]))
            ->keyBy(fn (array $subject): string => $this->subjectKey($subject))
            ->all();
        $synced = 0;

        foreach ($classIds as $classId) {
            try {
                $this->classRepository->mutateClassCurriculumSnapshot(
                    $classId,
                    fn (array $snapshot): array => $this->mergeProgramIntoSnapshot($snapshot, $programId, $liveSubjects)
                );
                $synced++;
            } catch (Throwable $exception) {
                report($exception);
            }
        }

        return $synced;
    }

    /**
     * Merge live program subjects into one class snapshot, keeping class-only changes.
     *
     * @param array $snapshot
     * @param int $programId
     * @param array $liveSubjects
     *
     * @return array
     */
    private function mergeProgramIntoSnapshot(array $snapshot, int $programId, array $liveSubjects): array
    {
        $base = $snapshot['program_base'] ?? [];
        $hasProgramBase = collect(array_keys($base))->contains(fn (string $key): bool => str_starts_with($key, $programId . '-'));
        $classKeys = [];

        foreach ($snapshot['subjects'] ?? [] as $index => $subject) {
            if ((int)($subject['program_id'] ?? 0) !== $programId) {
                continue;
            }

            $key = $this->subjectKey($subject);
            $classKeys[] = $key;
            $live = $liveSubjects[$key] ?? null;

            if (null === $live) {
                continue;
            }

            $snapshot['subjects'][$index]['sessions'] = $this->mergeSessions(
                array_key_exists($key, $base) ? $base[$key] : null,
                $live['sessions'],
                $subject['sessions'] ?? []
            );
        }

        if ($hasProgramBase) {
            foreach ($liveSubjects as $key => $live) {
                if (!in_array($key, $classKeys, true) && !array_key_exists($key, $base)) {
                    $snapshot['subjects'][] = $live;
                }
            }
        }

        foreach ($liveSubjects as $key => $live) {
            $base[$key] = $live['sessions'];
        }

        $snapshot['program_base'] = $base;

        return $snapshot;
    }

    /**
     * Apply program additions and removals since the base onto the class sessions.
     *
     * @param array|null $baseSessions
     * @param array $liveSessions
     * @param array $classSessions
     *
     * @return array
     */
    private function mergeSessions(?array $baseSessions, array $liveSessions, array $classSessions): array
    {
        $sessionCount = max(count($liveSessions), count($classSessions));

        for ($index = 0; $index < $sessionCount; $index++) {
            $liveItems = $this->itemsOf($liveSessions[$index] ?? []);

            if (!array_key_exists($index, $classSessions)) {
                $isNewSession = null === $baseSessions || !array_key_exists($index, $baseSessions);

                if ($isNewSession && array_key_exists($index, $liveSessions)) {
                    $classSessions[$index] = $liveSessions[$index];
                }

                continue;
            }

            $listKey = $this->itemListKey($classSessions[$index]);
            $classItems = $this->itemsOf($classSessions[$index]);
            $baseItems = null === $baseSessions
                ? null
                : $this->itemsOf($baseSessions[$index] ?? []);
            $baseKeys = null === $baseSessions
                ? null
                : array_map(fn (array $item): string => $this->itemKey($item), $baseItems);
            $liveKeys = array_map(fn (array $item): string => $this->itemKey($item), $liveItems);

            if (null !== $baseKeys) {
                $removedKeys = array_diff($baseKeys, $liveKeys);
                $classItems = array_values(array_filter(
                    $classItems,
                    function (array $item) use ($removedKeys, $baseKeys, $baseItems): bool {
                        $key = $this->itemKey($item);
                        $baseIndex = array_search($key, $baseKeys, true);

                        return !in_array($key, $removedKeys, true)
                            || false === $baseIndex
                            || $item !== $baseItems[$baseIndex];
                    }
                ));
            }

            foreach ($liveItems as $liveIndex => $liveItem) {
                $key = $this->itemKey($liveItem);
                $classKeys = array_map(fn (array $item): string => $this->itemKey($item), $classItems);

                $classIndex = array_search($key, $classKeys, true);

                if (false !== $classIndex) {
                    $baseIndex = null === $baseKeys ? false : array_search($key, $baseKeys, true);

                    if (false !== $baseIndex) {
                        $classItems[$classIndex] = $this->mergeItem(
                            $baseItems[$baseIndex],
                            $liveItem,
                            $classItems[$classIndex]
                        );
                    }

                    continue;
                }

                if (null !== $baseKeys && in_array($key, $baseKeys, true)) {
                    continue;
                }

                array_splice($classItems, $this->insertPosition($liveItems, $liveIndex, $classKeys), 0, [$liveItem]);
            }

            $classSessions[$index][$listKey] = $classItems;
        }

        ksort($classSessions);

        return array_values($classSessions);
    }

    /**
     * Update fields inherited from the program while keeping class edits.
     *
     * @param array $baseItem
     * @param array $liveItem
     * @param array $classItem
     *
     * @return array
     */
    private function mergeItem(array $baseItem, array $liveItem, array $classItem): array
    {
        if (
            in_array($liveItem['type'] ?? '', ['video', 'audio', 'scorm', 'xapi'], true)
            && empty($classItem['class_edit'])
            && $baseItem === $liveItem
        ) {
            return $liveItem;
        }

        foreach (array_unique(array_merge(array_keys($baseItem), array_keys($liveItem))) as $field) {
            $classHasField = array_key_exists($field, $classItem);
            $baseHasField = array_key_exists($field, $baseItem);

            if ($classHasField !== $baseHasField
                || ($classHasField && $classItem[$field] !== $baseItem[$field])) {
                continue;
            }

            if (array_key_exists($field, $liveItem)) {
                $classItem[$field] = $liveItem[$field];
            } else {
                unset($classItem[$field]);
            }
        }

        return $classItem;
    }

    /**
     * Find where a new program item goes: right after its closest earlier neighbour already in the class.
     *
     * @param array $liveItems
     * @param int $liveIndex
     * @param array $classKeys
     *
     * @return int
     */
    private function insertPosition(array $liveItems, int $liveIndex, array $classKeys): int
    {
        for ($previous = $liveIndex - 1; $previous >= 0; $previous--) {
            $position = array_search($this->itemKey($liveItems[$previous]), $classKeys, true);

            if (false !== $position) {
                return $position + 1;
            }
        }

        return 0;
    }

    /**
     * Identify a curriculum item by type and its original source.
     *
     * @param array $item
     *
     * @return string
     */
    private function itemKey(array $item): string
    {
        $type = strtolower((string)($item['type'] ?? ''));
        $type = match ($type) {
            'homework', 'bai_tap', 'center_hw' => 'hw',
            'exam' => 'center_exam',
            default => $type,
        };
        $source = $item['snapshot_source_id'] ?? null;

        if (empty($source)) {
            $source = $item['sourceId'] ?? $item['source_id'] ?? null;
        }

        if (empty($source)) {
            $source = $item['url'] ?? $item['cloudUrl'] ?? $item['name'] ?? '';
        }

        return $type . ':' . $source;
    }

    /**
     * Get the item list of a session.
     *
     * @param array $session
     *
     * @return array
     */
    private function itemsOf(array $session): array
    {
        $items = $session[$this->itemListKey($session)] ?? [];

        return array_values(array_filter(is_array($items) ? $items : [], 'is_array'));
    }

    /**
     * Resolve which key a session stores its items under.
     *
     * @param array $session
     *
     * @return string
     */
    private function itemListKey(array $session): string
    {
        foreach (self::ITEM_LIST_KEYS as $key) {
            if (array_key_exists($key, $session)) {
                return $key;
            }
        }

        return self::ITEM_LIST_KEYS[0];
    }

    /**
     * Build the "programId-subjectId" key of a subject.
     *
     * @param array $subject
     *
     * @return string
     */
    private function subjectKey(array $subject): string
    {
        return (int)($subject['program_id'] ?? 0) . '-' . (int)($subject['subject_id'] ?? 0);
    }
}
