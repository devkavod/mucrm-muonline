<?php

/**
 * Todos os direitos reservados. Licenciado pela MUCRM.
 * Em caso de dúvidas, acesse: https://mucrm.com.br/docs
 */

namespace MUCRM\modules\shop\models;

use MUCRM\engine\database\schema;
use MUCRM\modules\market\models\market_item;

/**
 * Item do catálogo (tabela mucrm_shop_items): um item do jogo (section + id_item) com nome, imagem,
 * tamanho no baú (x, y), requisitos, classes, dano/defesa e durabilidade.
 *
 * Base de quase todos os módulos que lidam com itens. active_in_market e active_in_workshop liberam
 * o item no mercado e no workshop.
 */
class shop_item extends schema
{
    protected string $table = "mucrm_shop_items";

    protected bool $timestamps = false;

    protected string $primaryKey = "id";

    protected $fillable = [
        'name',
        'image',
        'section',
        'id_item',
        'x',
        'y',
        'req_strength',
        'req_dexterity',
        'req_energy',
        'req_vitality',
        'req_leadership',
        'req_level',
        'dw',
        'dk',
        'fe',
        'mg',
        'dl',
        'su',
        'rf',
        'defense',
        'attackspeed',
        'damage_min',
        'damage_max',
        'durability',
        'use_level',
        'active_in_market',
        'active_in_workshop',
    ];

    protected $casts = [
        'active_in_market'  => 'boolean',
        'active_in_workshop' => 'boolean',
    ];

    /** Se é um pendant (o nome começa com "Pendant"). */
    public function isPendant(): bool
    {
        return str_starts_with($this->name, 'Pendant');
    }

    /** Se é arma (seções 0 a 5). */
    public function isWeapon(): bool
    {
        return $this->section >= 0 && $this->section <= 5;
    }

    /** Ofertas desse item na loja. */
    public function offers()
    {
        return $this->has_many(shop_offer::class, 'item_proto_id', 'id');
    }

    /** Pacotes de combo que incluem o item. */
    public function combo_items()
    {
        return $this->has_many(shop_combo_package_item::class, 'item_proto_id', 'id');
    }

    /** Anúncios desse item no mercado. */
    public function market_items()
    {
        return $this->has_many(market_item::class, 'item_proto_id', 'id');
    }
}
