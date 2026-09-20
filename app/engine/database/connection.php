<?php

namespace MUCRM\engine\database;

use MUCRM\engine\eloquent\builder;
use MUCRM\engine\support\log;
use PDO;
use PDOException;

final class connection
{
    /** @var object|null Proxy PDO */
    private static ?object $instance = null;

    /** @var PDO|null PDO bruto (FETCH_ASSOC) para queries diretas */
    private static ?PDO $pdo = null;

    /**
     * Retorna o proxy usado pelo Eloquent / facade DB.
     */
    public static function get_instance(): object
    {
        if (self::$instance !== null) {
            return self::$instance;
        }

        try {
            $driver   = (string) config('system.database.default');
            $host     = (string) config("system.database.{$driver}.connection.host");
            $port     = (string) config("system.database.{$driver}.connection.port");
            $dbname   = (string) config("system.database.{$driver}.connection.database");
            $username = (string) config("system.database.{$driver}.connection.username");
            $password = (string) config("system.database.{$driver}.connection.password");

            $dsn = match ($driver) {
                'dblib'  => "dblib:host={$host}:{$port};dbname={$dbname}",
                'sqlsrv' => "sqlsrv:Server={$host},{$port};Database={$dbname}",
                'pgsql'  => "pgsql:host={$host};port={$port};dbname={$dbname}",
                default  => "mysql:host={$host};port={$port};dbname={$dbname};charset=utf8mb4",
            };

            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ,
                PDO::ATTR_CASE               => PDO::CASE_NATURAL,
            ];

            if ($driver === 'dblib') {
                $options[PDO::ATTR_EMULATE_PREPARES] = true;
            } elseif ($driver === 'sqlsrv') {
                $options[PDO::SQLSRV_ATTR_ENCODING] = PDO::SQLSRV_ENCODING_UTF8;
            } elseif ($driver === 'pgsql') {
                $options[PDO::ATTR_STRINGIFY_FETCHES] = false;
                $options[PDO::ATTR_EMULATE_PREPARES]  = true;
                $options[PDO::ATTR_TIMEOUT]           = 30;
                $options[PDO::ATTR_PERSISTENT]        = false;
                $options[PDO::ATTR_AUTOCOMMIT]        = true;
            } else {
                $options[PDO::ATTR_STRINGIFY_FETCHES] = false;
            }

            $pdo       = new PDO($dsn, $username, $password, $options);
            self::$pdo = $pdo;

            self::$instance = new class ($pdo) {
                public function __construct(private readonly PDO $pdo)
                {
                }

                public function getPdo(): PDO
                {
                    return $this->pdo;
                }

                public function grammar(): object
                {
                    $driver = (string) config('system.database.default');

                    return match ($driver) {
                        'mysql' => new \MUCRM\engine\eloquent\query\mysql_grammar(),
                        'pgsql' => new \MUCRM\engine\eloquent\query\postgre_grammar(),
                        'sqlsrv', 'dblib' => new \MUCRM\engine\eloquent\query\sql_server_grammar(),
                        default => throw new \RuntimeException("grammar não suportado para driver {$driver}"),
                    };
                }

                public function table(string $table): builder
                {
                    return new builder($this->pdo, $table, \stdClass::class);
                }

                /**
                 * Cria uma expressão SQL bruta (equivalente ao DB::raw() do Laravel).
                 *
                 * @param string $value Expressão SQL (ex: "SUM(price) as total").
                 */
                public function raw(string $value): \MUCRM\engine\eloquent\query\expression
                {
                    return new \MUCRM\engine\eloquent\query\expression($value);
                }

                public function inTransaction(): bool
                {
                    return $this->pdo->inTransaction();
                }

                public function transaction(callable $callback): mixed
                {
                    $this->pdo->beginTransaction();

                    try {
                        $result = $callback();
                        $this->pdo->commit();

                        return $result;
                    } catch (\Throwable $e) {
                        $this->pdo->rollBack();

                        log::error('Transaction falhou e foi revertida', [
                            'message' => $e->getMessage(),
                            'file'    => $e->getFile(),
                            'line'    => $e->getLine(),
                        ]);

                        throw $e;
                    }
                }

                public function __call(string $method, array $args): mixed
                {
                    return $this->pdo->{$method}(...$args);
                }
            };
        } catch (PDOException $exception) {
            log::error('Falha na conexão com o banco de dados', [
                'message' => $exception->getMessage(),
                'driver'  => $driver ?? 'unknown',
                'host'    => $host ?? 'unknown',
                'dbname'  => $dbname ?? 'unknown',
            ]);

            throw new \RuntimeException('Erro ao conectar ao banco de dados', 500, $exception);
        }

        return self::$instance;
    }

    /**
     * PDO bruto (modo associativo) para queries diretas.
     */
    public static function pdo(): PDO
    {
        self::get_instance();

        if (self::$pdo === null) {
            throw new \RuntimeException('PDO não inicializado.');
        }

        self::$pdo->set_attribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

        return self::$pdo;
    }
}
