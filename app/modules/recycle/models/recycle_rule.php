<?php

namespace MUCRM\modules\recycle\models;

use MUCRM\engine\database\schema;
use MUCRM\engine\eloquent\concerns\has_uuids;
use MUCRM\modules\shop\models\shop_item;

/**
 * Regra de reciclagem (tabela mucrm_recycle_rules): item da loja, nível mínimo, tipos aceitos
 * (allow_*), moeda (currency_type) e recompensa (reward_amount).
 */
class recycle_rule extends schema
{
    use has_uuids;

    protected string $table = 'mucrm_recycle_rules';

    protected string $primaryKey = 'id';

    protected $fillable = [
        'item_proto_id',
        'min_level',
        'allow_normal',
        'allow_excellent',
        'allow_ancient',
        'allow_harmony',
        'allow_socket',
        'allow_380',
        'currency_type',
        'reward_amount',
        'status',
    ];

    protected $casts = [
        'item_proto_id'   => 'integer',
        'min_level'       => 'integer',
        'allow_normal'    => 'boolean',
        'allow_excellent' => 'boolean',
        'allow_ancient'   => 'boolean',
        'allow_harmony'   => 'boolean',
        'allow_socket'    => 'boolean',
        'allow_380'       => 'boolean',
        'currency_type'   => 'integer',
        'reward_amount'   => 'integer',
        'status'          => 'boolean',
    ];

    /** Item da loja (shop_item) da regra. */
    public function proto()
    {
        return $this->belongs_to(shop_item::class, 'item_proto_id', 'id');
    }
}
