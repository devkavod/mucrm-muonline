<?php

namespace MUCRM\modules\item_editor\models;

use MUCRM\engine\database\schema;
use MUCRM\engine\eloquent\concerns\has_uuids;

/**
 * Auditoria do editor de baú (tabela mucrm_item_editor_logs): quem alterou, qual conta, operação,
 * slot e hex antes/depois.
 */
class item_editor_log extends schema
{
    use has_uuids;

    public const OP_ADD    = 'add';
    public const OP_EDIT   = 'edit';
    public const OP_DELETE = 'delete';

    protected string $table = 'mucrm_item_editor_logs';

    protected string $primaryKey = 'id';

    protected $fillable = [
        'account',
        'character_name',
        'operation',
        'slot',
        'old_hex',
        'new_hex',
        'item_label',
        'admin',
    ];

    protected $casts = [
        'slot' => 'integer',
    ];
}
