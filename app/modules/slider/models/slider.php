<?php

/**
 * Todos os direitos reservados. Licenciado pela MUCRM.
 * Em caso de dúvidas, acesse: https://mucrm.com.br/docs
 */
namespace MUCRM\modules\slider\models;

use MUCRM\engine\eloquent\concerns\has_uuids;
use MUCRM\engine\database\schema;
class slider extends schema
{
    use has_uuids;

    protected string $table = "mucrm_sliders";

    protected bool $timestamps = false;

    protected string $primaryKey = "id";

    protected $fillable = ['image', 'type', 'description', 'url', 'active'];

    protected $casts = [
        'active' => 'boolean',
    ];
}
