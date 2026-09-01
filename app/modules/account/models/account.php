<?php

declare(strict_types=1);
namespace MUCRM\account\models;

use MUCRM\engine\database\schema;

/**
 * Schema de conta — referência MEMB_INFO / domínio Account.
 */
final class account extends schema
{
    protected string $source = 'MEMB_INFO';

    protected array $allow = [
        'memb___id',
        'memb__pwd',
        'memb_name',
        'mail_addr',
        'AccountExpireDate',
        'vip',
    ];

    protected array $deny = [
        'memb__pwd',
    ];

    protected string $key = 'memb___id';
}
