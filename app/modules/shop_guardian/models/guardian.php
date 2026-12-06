<?php

/**
 * Todos os direitos reservados. Licenciado pela MUCRM.
 * Em caso de dúvidas, acesse: https://mucrm.com.br/docs
 */

namespace MUCRM\modules\shop_guardian\models;

use MUCRM\engine\database\schema;
use MUCRM\engine\eloquent\concerns\has_uuids;

/**
 * Pacote do Guardião (tabela mucrm_guardian_packages): preço, moeda, estoque (limited, quantity,
 * sold) e itens.
 */
class guardian extends schema
{
    use has_uuids;

    protected string $table = 'mucrm_guardian_packages';

    protected string $primaryKey = 'id';

    protected bool $timestamps = false;

    protected $casts = [
        'limited' => 'boolean',
        'active'  => 'boolean',
    ];

    protected $fillable = [
        'name',
        'imagem',
        'price',
        'description',
        'limited',
        'quantity',
        'sold',
        'coin_discount',
        'active',
    ];

    public function items()
    {
        return $this->has_many(guardian_item::class, 'package_id', 'id');
    }

}
