<?php

namespace App\Repository\Center;

use App\Entity\Center\CenterConfigBaoNghi;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class CenterConfigBaoNghiRepository
{
    /**
     * Get paginated list of leave configurations.
     *
     * @param int|null $centerId
     * @param string|null $search
     * @param string|null $scope
     * @param string|null $status
     *
     * @return LengthAwarePaginator
     */
    public function getList($centerId = null, $search = null, $scope = null, $status = null)
    {
        $query = CenterConfigBaoNghi::query();

        if ($centerId) {
            $query->where(function ($q) use ($centerId) {
                $q->where('center_id', $centerId)
                  ->orWhereNull('center_id')
                  ->orWhere('pham_vi', 'global');
            });
        }

        if ($search) {
            $query->where('ten_cau_hinh', 'LIKE', "%{$search}%");
        }

        if ($scope) {
            $query->where('pham_vi', $scope);
        }

        if ($status) {
            $query->where('trang_thai', $status);
        }

        return $query->orderBy('id', 'desc')->paginate(10);
    }

    /**
     * Find configuration by ID.
     *
     * @param int $id
     *
     * @return CenterConfigBaoNghi|null
     */
    public function findById($id)
    {
        return CenterConfigBaoNghi::find($id);
    }

    /**
     * Find a selectable leave configuration for a center.
     *
     * @param int $id
     * @param int|null $centerId
     *
     * @return CenterConfigBaoNghi|null
     */
    public function findAvailableForCenter(int $id, ?int $centerId): ?CenterConfigBaoNghi
    {
        /** @var CenterConfigBaoNghi|null $config */
        $config = $this->selectableForCenter($centerId)
            ->whereKey($id)
            ->first();

        return $config;
    }

    /**
     * Get selectable leave configurations for a center.
     *
     * @param int|null $centerId
     *
     * @return Collection
     */
    public function getSelectableForCenter(?int $centerId): Collection
    {
        return $this->selectableForCenter($centerId)
            ->orderByDesc('id')
            ->get();
    }

    /**
     * Create or update configuration.
     *
     * @param array $data
     * @param int|null $id
     *
     * @return CenterConfigBaoNghi
     */
    public function save($data, $id = null)
    {
        return DB::transaction(function () use ($data, $id) {
            if ($id) {
                $config = CenterConfigBaoNghi::find($id);

                if ($config) {
                    $config->update($data);
                    $this->syncClassTargets($config);

                    return $config;
                }
            }

            $config = CenterConfigBaoNghi::create($data);
            $this->syncClassTargets($config);

            return $config;
        });
    }

    /**
     * Archive configuration.
     *
     * @param int $id
     *
     * @return bool
     */
    public function archive($id)
    {
        $config = CenterConfigBaoNghi::find($id);

        if ($config) {
            $config->trang_thai = 'private';

            return $config->save();
        }

        return false;
    }

    /**
     * Resolve the most relevant leave configuration for a class.
     *
     * @param int|null $classId
     * @param int|null $courseId
     * @param int|null $programId
     * @param int|null $centerId
     *
     * @return object|null
     */
    public function resolveForClass($classId, $courseId = null, $programId = null, $centerId = null)
    {
        $allConfigs = CenterConfigBaoNghi::where('trang_thai', 'public')
            ->where(function ($q) use ($centerId) {
                if ($centerId) {
                    $q->where('center_id', $centerId)
                      ->orWhereNull('center_id')
                      ->orWhere('pham_vi', 'global');
                }
            })
            ->orderBy('id', 'desc')
            ->get();

        if ($classId) {
            foreach ($allConfigs as $cfg) {
                if ('class' === $cfg->pham_vi && is_array($cfg->target_ids) && in_array((int)$classId, array_map('intval', $cfg->target_ids))) {
                    return $cfg;
                }
            }
        }

        if ($courseId) {
            foreach ($allConfigs as $cfg) {
                if ('course' === $cfg->pham_vi && is_array($cfg->target_ids) && in_array((int)$courseId, array_map('intval', $cfg->target_ids))) {
                    return $cfg;
                }
            }
        }

        if ($programId) {
            foreach ($allConfigs as $cfg) {
                if ('program' === $cfg->pham_vi && is_array($cfg->target_ids) && in_array((int)$programId, array_map('intval', $cfg->target_ids))) {
                    return $cfg;
                }
            }
        }

        return $allConfigs->first(fn ($cfg) => in_array($cfg->pham_vi, ['center', 'global'])) ?? $allConfigs->first();
    }

    /**
     * Resolve student and teacher leave quotas for a class.
     *
     * @param int|null $classId
     * @param int|null $courseId
     * @param int|null $programId
     * @param int|null $centerId
     *
     * @return array
     */
    public function resolveQuotaValues($classId = null, $courseId = null, $programId = null, $centerId = null): array
    {
        if ($classId) {
            $class = DB::table('table_center_lophocphan')->where('id', $classId)->first();

            if ($class && !empty($class->so_buoi_hv_nghi_toi_da) && (int)$class->so_buoi_hv_nghi_toi_da > 0) {
                return [
                    'hv_max' => (int)$class->so_buoi_hv_nghi_toi_da,
                    'gv_max' => (int)($class->so_buoi_gv_nghi_toi_da ?? 3),
                    'source' => 'class',
                ];
            }
        }

        $cfg = $this->resolveForClass($classId, $courseId, $programId, $centerId);

        if ($cfg) {
            return [
                'hv_max' => (int)($cfg->hv_max_leave_days ?? 4),
                'gv_max' => (int)($cfg->gv_max_leave_days_monthly ?? 3),
                'source' => 'config',
                'config_name' => $cfg->ten_cau_hinh ?? 'Mặc định',
            ];
        }

        return ['hv_max' => 4, 'gv_max' => 3, 'source' => 'default'];
    }

    public function seedDefaultIfEmpty($centerId = null)
    {
    }

    /**
     * Get names of classes directly using a configuration.
     *
     * @param int $configId
     *
     * @return array
     */
    public function getAppliedClassNames(int $configId): array
    {
        return DB::table('table_center_lophocphan')
            ->where('center_config_baonghi_id', $configId)
            ->whereNull('deleted_at')
            ->pluck(DB::raw('COALESCE(ten_lop, ma_lop) AS ten'))
            ->all();
    }

    /**
     * Get configuration targets by scope.
     *
     * @param string $scope
     * @param array|null $targetIds
     *
     * @return Collection
     */
    public function getTargets(string $scope, ?array $targetIds = null): Collection
    {
        $columns = match ($scope) {
            'class' => ['table_center_lophocphan', 'COALESCE(ten_lop, ma_lop)', 'ma_lop'],
            'course' => ['table_center_khoa_hoc', 'ten', "''"],
            'program' => ['table_center_program', 'ten', 'ma'],
            default => null,
        };

        if (null === $columns) {
            return collect();
        }

        [$table, $name, $code] = $columns;
        $query = DB::table($table)->select('id', DB::raw($name . ' AS name'), DB::raw($code . ' AS code'));

        if (null === $targetIds) {
            $query->whereNull('deleted_at');
        } else {
            $query->whereIn('id', $targetIds);
        }

        return $query->get();
    }

    /**
     * Get selectable configuration targets.
     *
     * @param string $scope
     *
     * @return Collection
     */
    public function getTargetOptions(string $scope): Collection
    {
        return $this->getTargets($scope)->map(static fn (object $target): object => (object)[
            'id' => $target->id,
            'ten' => $target->name,
            'ma' => $target->code ?? '',
        ]);
    }

    /**
     * Build the selectable leave configuration query.
     *
     * @param int|null $centerId
     *
     * @return Builder
     */
    private function selectableForCenter(?int $centerId): Builder
    {
        return CenterConfigBaoNghi::query()
            ->where('trang_thai', '!=', 'private')
            ->where(function ($query) use ($centerId) {
                if (null !== $centerId) {
                    $query->where('center_id', $centerId)
                        ->orWhereNull('center_id')
                        ->orWhere('pham_vi', 'global');
                }
            });
    }

    /**
     * Apply a class-scoped configuration to its selected classes.
     *
     * @param CenterConfigBaoNghi $config
     *
     * @return void
     */
    private function syncClassTargets(CenterConfigBaoNghi $config): void
    {
        if ('class' !== $config->pham_vi) {
            return;
        }

        $classIds = array_values(array_unique(array_filter(array_map('intval', $config->target_ids ?? []))));
        DB::table('table_center_lophocphan')
            ->where('center_config_baonghi_id', $config->id)
            ->whereNotIn('id', $classIds)
            ->update(['center_config_baonghi_id' => null]);

        if ([] !== $classIds) {
            DB::table('table_center_lophocphan')
                ->whereIn('id', $classIds)
                ->update(['center_config_baonghi_id' => $config->id]);
        }
    }
}
