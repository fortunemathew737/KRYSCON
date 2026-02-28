<?php
namespace App\Services;

use App\DB;

class Audit
{
    public static function log(?int $actorId, string $action, ?string $targetType = null, ?int $targetId = null, $meta = null)
    {
        $pdo = DB::getConnection();
        $stmt = $pdo->prepare('INSERT INTO audit_logs (actor_id, action, target_type, target_id, meta) VALUES (:actor_id, :action, :target_type, :target_id, :meta)');
        $stmt->execute([
            'actor_id' => $actorId,
            'action' => $action,
            'target_type' => $targetType,
            'target_id' => $targetId,
            'meta' => is_string($meta) ? $meta : json_encode($meta)
        ]);
    }
}
