<?php
namespace MUCRM\engine\support\facades;

/**
 * @mixin \PDO
 */
class db extends facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'db';
    }
}
