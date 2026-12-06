<?php

namespace MUCRM\modules\item_editor\support;

use MUCRM\modules\item_editor\models\item_editor_log;

/**
 * Grava a auditoria das operações do editor de baú.
 */
class item_editor_audit
{
    /** Registra uma operação (add/delete) com conta, admin, slot e hex antigo/novo. */
    public static function record(
        string $account,
        string $operation,
        string $admin,
        ?string $characterName = null,
        ?int $slot = null,
        ?string $oldHex = null,
        ?string $newHex = null,
        ?string $itemLabel = null
    ): item_editor_log {
        return item_editor_log::create([
            'account'         => mb_substr($account, 0, 10),
            'character_name'  => $characterName ? mb_substr($characterName, 0, 10) : null,
            'operation'       => $operation,
            'slot'            => $slot,
            'old_hex'         => $oldHex ? mb_substr(strtoupper($oldHex), 0, 64) : null,
            'new_hex'         => $newHex ? mb_substr(strtoupper($newHex), 0, 64) : null,
            'item_label'      => $itemLabel ? mb_substr($itemLabel, 0, 150) : null,
            'admin'           => mb_substr($admin, 0, 50),
        ]);
    }
}
