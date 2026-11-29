<?php

namespace App\Traits;

use App\Service\AuditTrailService;

/**
 * Trait HasAuditTrail
 *
 * Tái sử dụng trong cả Handler và Service để ghi audit trail.
 *
 * Cách dùng:
 *   class MyHandler {
 *       use HasAuditTrail;
 *
 *       public function deleteItem($id) {
 *           DB::table('...')->delete($id);
 *           $this->trail('deleteItem', ['id' => $id]);
 *       }
 *   }
 */
trait HasAuditTrail
{
    /**
     * Ghi một bản ghi audit trail.
     *
     * @param string $action Tên action/method (ví dụ: 'deleteSvLhp')
     * @param array $context Dữ liệu ngữ cảnh tuỳ ý (id, masv, v.v.)
     */
    protected function trail(string $action, array $context = []): void
    {
        app(AuditTrailService::class)->log(static::class, $action, $context);
    }
}
