<?php

/**
 * Instalador MUCRM — aplica schema principal + schemas/{driver}/*.sql
 * automaticamente para o driver escolhido.
 */

header('Content-Type: application/json; charset=utf-8');

/**
 * Resposta JSON padronizada do instalador.
 */
function installResponse(
    string $title,
    string $message,
    string $icon = 'error',
    bool $clear = false,
    string $redirect = ''
): void {
    echo json_encode([
        'title'    => $title,
        'message'  => $message,
        'icon'     => $icon,
        'clear'    => $clear,
        'refresh'  => false,
        'redirect' => $redirect,
    ], JSON_UNESCAPED_UNICODE);

    exit;
}

/**
 * Mapa de módulos instaláveis.
 * core → install/schema.sql (SQL Server)
 * demais → install/schemas/{driver}/{file}
 *
 * @return array<string, array{file:?string, sqlsrv_only:bool, label:string}>
 */
function installModules(): array
{
    return [
        'core' => [
            'label'       => 'Schema principal',
            'file'        => null,
            'sqlsrv_only' => true,
        ],
        'mucrm_jobs' => [
            'label'       => 'Fila de Jobs',
            'file'        => 'mucrm_jobs.sql',
            'sqlsrv_only' => false,
        ],
        'mucrm_failed_jobs' => [
            'label'       => 'Failed Jobs',
            'file'        => 'mucrm_failed_jobs.sql',
            'sqlsrv_only' => false,
        ],
        'mucrm_api_tokens' => [
            'label'       => 'API Tokens',
            'file'        => 'mucrm_api_tokens.sql',
            'sqlsrv_only' => false,
        ],
        'users' => [
            'label'       => 'Usuários',
            'file'        => 'users.sql',
            'sqlsrv_only' => false,
        ],
        
    ];
}

/**
 * Resolve o driver PDO efetivo (sqlsrv|dblib|mysql).
 */
function resolvePdoDriver(string $selected): string
{
    if ($selected === 'mysql') {
        if (!extension_loaded('pdo_mysql')) {
            throw new Exception('Extensão pdo_mysql não está disponível neste PHP.');
        }

        return 'mysql';
    }

    if (extension_loaded('pdo_dblib')) {
        return 'dblib';
    }

    if (extension_loaded('pdo_sqlsrv')) {
        return 'sqlsrv';
    }

    throw new Exception('Nenhum driver SQL Server disponível (pdo_sqlsrv / pdo_dblib).');
}

/**
 * Cria a conexão PDO.
 */
function createPdoConnection(
    string $pdoDriver,
    string $host,
    string $port,
    string $database,
    string $username,
    string $password
): PDO {
    if ($pdoDriver === 'mysql') {
        $dsn = "mysql:host={$host};port={$port};dbname={$database};charset=utf8mb4";
    } elseif ($pdoDriver === 'dblib') {
        $dsn = "dblib:host={$host}:{$port};dbname={$database}";
    } else {
        $dsn = "sqlsrv:Server={$host},{$port};Database={$database}";
    }

    $pdo = new PDO($dsn, $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);

    return $pdo;
}

/**
 * Executa um arquivo SQL respeitando batches GO (SQL Server) ou ; (MySQL).
 *
 * @return int Quantidade de statements executados
 */
function runSqlFile(PDO $pdo, string $path, string $pdoDriver): int
{
    if (!file_exists($path)) {
        throw new Exception("Arquivo SQL não encontrado: {$path}");
    }

    $sql = file_get_contents($path);

    if ($sql === false || trim($sql) === '') {
        return 0;
    }

    // Remove comentários de bloco /* ... */ (útil no MySQL se houver)
    $sql = preg_replace('#/\*.*?\*/#s', '', $sql) ?? $sql;

    if (in_array($pdoDriver, ['sqlsrv', 'dblib'], true)) {
        $batches = preg_split("/^\s*GO\s*$/im", $sql) ?: [];
    } else {
        // MySQL: split por ; fora de strings simples (heurística suficiente para schemas)
        $batches = preg_split('/;\s*(?=(?:[^\'"]|\'[^\']*\'|"[^"]*")*$)/', $sql) ?: [];
    }

    $executed = 0;

    foreach ($batches as $batch) {
        $batch = trim($batch);

        if ($batch === '' || str_starts_with($batch, '--')) {
            // Batch só com comentários de linha
            $withoutComments = trim(preg_replace('/^--.*$/m', '', $batch) ?? '');

            if ($withoutComments === '') {
                continue;
            }

            $batch = $withoutComments;
        }

        // Limpa linhas de comentário restantes no início
        $lines = preg_split("/\r\n|\n|\r/", $batch) ?: [];
        $clean = [];

        foreach ($lines as $line) {
            if (preg_match('/^\s*--/', $line)) {
                continue;
            }
            $clean[] = $line;
        }

        $batch = trim(implode("\n", $clean));

        if ($batch === '') {
            continue;
        }

        $pdo->exec($batch);
        $executed++;
    }

    return $executed;
}

/**
 * Atualiza bootstrap/config/system.php com conexão e licença.
 */
function updateSystemConfigFile(
    string $configDriver,
    string $host,
    string $port,
    string $database,
    string $username,
    string $password,
    string $licenseKey
): void {
    $configPath = __DIR__ . '/../config/system.php';

    if (!file_exists($configPath)) {
        throw new Exception('Arquivo config/system.php não encontrado.');
    }

    $config = include $configPath;

    if (!is_array($config)) {
        throw new Exception('O arquivo system.php não retornou um array válido.');
    }

    $config['license']['master_key'] = trim($licenseKey);
    $config['database']['default']   = $configDriver;

    $connection = [
        'driver'   => $configDriver === 'dblib' ? 'dblib' : $configDriver,
        'host'     => $host,
        'port'     => (string) $port,
        'database' => $database,
        'username' => $username,
        'password' => (string) $password,
    ];

    if ($configDriver === 'mysql') {
        $config['database']['mysql']['connection'] = $connection;
    } else {
        // sqlsrv e dblib compartilham o bloco sqlsrv no config legado;
        // se dblib, grava também em sqlsrv para UI e mantém default=dblib se existir chave.
        $config['database']['sqlsrv']['connection'] = array_merge($connection, [
            'driver' => 'sqlsrv',
        ]);

        if ($configDriver === 'dblib') {
            if (!isset($config['database']['dblib'])) {
                $config['database']['dblib'] = ['connection' => []];
            }
            $config['database']['dblib']['connection'] = $connection;
        }
    }

    $export = var_export($config, true);
    $export = preg_replace("/array\s*\(/", '[', $export);
    $export = preg_replace("/\),/", '],', $export);
    $export = rtrim($export, ')') . ']';

    file_put_contents($configPath, "<?php\n\nreturn " . $export . ";\n");
}

// ---------------------------------------------------------------------------
// Entry
// ---------------------------------------------------------------------------

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    installResponse('Erro', 'Método não permitido. Use POST.', 'error');
}

if (file_exists(__DIR__ . '/install.lock')) {
    installResponse('Já instalado', 'O sistema já foi instalado. Remova install.lock para reinstalar.', 'error');
}

$selectedDriver = strtolower(trim((string) ($_POST['driver'] ?? 'sqlsrv')));
$host           = trim((string) ($_POST['ip'] ?? ''));
$port           = trim((string) ($_POST['port'] ?? ''));
$database       = trim((string) ($_POST['dbname'] ?? ''));
$username       = trim((string) ($_POST['username'] ?? ''));
$password       = (string) ($_POST['password'] ?? '');
$licenseKey     = trim((string) ($_POST['license_key'] ?? ''));

if (!in_array($selectedDriver, ['sqlsrv', 'mysql'], true)) {
    installResponse('Erro', 'Driver inválido. Selecione SQL Server ou MySQL.', 'error');
}

if ($host === '' || $port === '' || $database === '' || $username === '' || $licenseKey === '') {
    installResponse('Erro', 'Preencha todos os campos obrigatórios (incluindo usuário e licença).', 'error');
}

try {
    $pdoDriver = resolvePdoDriver($selectedDriver);
    $pdo       = createPdoConnection($pdoDriver, $host, $port, $database, $username, $password);

    $catalog   = installModules();
    $schemaDir = __DIR__ . '/schemas/' . ($selectedDriver === 'mysql' ? 'mysql' : 'sqlsrv');
    $ran       = [];
    $totalStmt = 0;

    // Instala tudo por padrão: todos os módulos compatíveis com o driver.
    foreach ($catalog as $modKey => $mod) {
        if ($mod['sqlsrv_only'] && $selectedDriver !== 'sqlsrv') {
            continue;
        }

        if ($modKey === 'core') {
            $path = __DIR__ . '/schema.sql';
        } else {
            $path = $schemaDir . '/' . $mod['file'];
        }

        $count = runSqlFile($pdo, $path, $pdoDriver);
        $totalStmt += $count;
        $ran[] = $mod['label'] . " ({$count} stmt)";
    }

    if ($ran === []) {
        throw new Exception('Nenhum schema compatível com o driver selecionado foi executado.');
    }

    // Config default: mysql | sqlsrv | dblib
    $configDriver = $pdoDriver;
    updateSystemConfigFile($configDriver, $host, $port, $database, $username, $password, $licenseKey);

    file_put_contents(__DIR__ . '/install.lock', date('Y-m-d\TH:i:s'));

    installResponse(
        'Tudo certo',
        'Instalação concluída. Aplicado: ' . implode(', ', $ran) . '.',
        'success',
        true,
        '/'
    );
} catch (PDOException $e) {
    installResponse(
        'Erro na conexão',
        'Não foi possível conectar ou executar SQL. ' . $e->getMessage(),
        'error'
    );
} catch (Throwable $e) {
    installResponse('Erro', $e->getMessage(), 'error');
}
