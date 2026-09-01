<?php
namespace MUCRM\engine\support\facades;

use Exception;
use MUCRM\engine\eloquent\container;
abstract class facade
{
    protected static function getFacadeAccessor(): string
    {
        throw new Exception("A facade não implementou o método getFacadeAccessor.");
    }

    public static function __callStatic($method, $arguments)
    {
        $accessor = static::getFacadeAccessor();

        $instance = container::get($accessor);

        if (!$instance) {
            throw new Exception("A instância '{$accessor}' não foi encontrada no container.");
        }

        return $instance->$method(...$arguments);
    }
}
