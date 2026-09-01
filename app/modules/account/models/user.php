<?php

/**
 * Todos os direitos reservados. Licenciado pela MUCRM.
 * Em caso de dúvidas, acesse: https://mucrm.com.br/docs
 */
namespace MUCRM\account\models;

use MUCRM\engine\database\schema;
use MUCRM\engine\auth\concerns\has_api_tokens;
class user extends schema
{
    use has_api_tokens;
    
    protected string $table = "accounts";

    protected bool $timestamps = true;

    protected string $primaryKey = "id";

    protected array $guarded = [];

    protected array $allowLazy = [];

    protected $casts = [];

    protected $hidden = [];

}
