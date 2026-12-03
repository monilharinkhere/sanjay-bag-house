<?php

namespace App\Services;

use App\Models\AdminActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

class AuditLogService
{
    public static function log(
        string $action,
        string $module,
        string $description,
        ?Model $subject = null,
        array $properties = []
    ): ?AdminActivityLog {
        try {
            if (! Schema::hasTable('admin_activity_logs')) {
                return null;
            }

            $request = request();

            return AdminActivityLog::create([
                'user_id' => Auth::id(),
                'action' => $action,
                'module' => $module,
                'subject_type' => $subject ? $subject::class : null,
                'subject_id' => $subject?->getKey(),
                'description' => $description,
                'properties' => $properties ?: null,
                'ip_address' => $request?->ip(),
                'user_agent' => $request ? substr((string) $request->userAgent(), 0, 500) : null,
                'created_at' => now(),
            ]);
        } catch (\Throwable) {
            return null;
        }
    }

    public function record(
        string $action,
        string $module,
        string $description,
        ?Model $subject = null,
        array $properties = []
    ): ?AdminActivityLog {
        return self::log($action, $module, $description, $subject, $properties);
    }
}
