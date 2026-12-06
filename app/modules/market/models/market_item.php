<?php

/**
 * Todos os direitos reservados. Licenciado pela MUCRM.
 * Em caso de dúvidas, acesse: https://mucrm.com.br/docs
 */

namespace MUCRM\modules\market\models;

use MUCRM\engine\database\schema;
use MUCRM\engine\eloquent\concerns\has_uuids;
use MUCRM\modules\account\models\user;
use MUCRM\modules\shop\models\shop_item;

/**
 * Anúncio de item à venda (tabela mucrm_market_items): vendedor, item da loja (proto), hex do item
 * e preço.
 */
class market_item extends schema
{
    use has_uuids;

    protected string $table = 'mucrm_market_items';

    protected string $primaryKey = 'id';

    protected $fillable = [
        'username',
        'item_proto_id',
        'item_hex',
        'price',
        'tooltip',
        'tooltip_html',
        'details',
    ];

    protected $tooltip = [];

    /** Item da loja (shop_item) correspondente. */
    public function proto()
    {
        return $this->belongs_to(shop_item::class, "item_proto_id", "id");
    }

    public function user()
    {
        return $this->has_one(user::class, 'memb___id', 'username');
    }
}
