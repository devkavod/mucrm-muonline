<?php

/**
 * Todos os direitos reservados. Licenciado pela MUCRM.
 * Em caso de dúvidas, acesse: https://mucrm.com.br/docs
 */

namespace MUCRM\modules\shop_guardian\models;

use MUCRM\engine\database\schema;

/**
 * Item de um pacote do Guardião (tabela mucrm_guardian_package_items): seção, índice, nível,
 * durabilidade, opções e dias.
 */
class guardian_item extends schema
{
    protected string $table = 'mucrm_guardian_package_items';

    protected string $primaryKey = 'id';

    protected bool $timestamps = false;

    protected $fillable = [
        'package_id',
        'name',
        'section',
        'id_item',
        'level',
        'dur',
        'skill',
        'luck',
        'opt',
        'exc',
        'days',
    ];

    public function package()
    {
        return $this->belongs_to(guardian::class, 'package_id', 'id');
    }

}
