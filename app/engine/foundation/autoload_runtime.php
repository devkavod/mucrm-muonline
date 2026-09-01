<?php
namespace MUCRM\engine\foundation;

use Exception;
use MUCRM\engine\template\view;
use MUCRM\engine\database\connection;
use MUCRM\engine\eloquent\{container, model};
use MUCRM\engine\http\http;
use MUCRM\engine\providers\service_provider;
use MUCRM\engine\router\router;
use MUCRM\engine\support\config\config;
use MUCRM\engine\support\{log, session, session_provider};
class autoload_runtime
{
    private static string $basePath;

    private static string $configurationPath;

    /**
     * Inicializa o ecossistema MUCRM, preparando ambiente, configurações e serviços principais.
     *
     * @param string $basePath Caminho raiz da aplicação (__DIR__)
     * @return void
     */
    public static function boot_engine_only(string $basePath): void
    {
        self::$basePath = rtrim($basePath, '/');
        self::register_facades();
        self::load_configurations();
        if (php_sapi_name() !== 'cli') {
            session::start();
        }
        self::register_core();
    }

    public static function boot(string $basePath): void
    {
        self::$basePath = rtrim($basePath, '/');

        self::register_error_handler();

        $hiddenName = 'session_meta_data.cache';

        self::$configurationPath = self::$basePath . '/storage/framework/cache/' . $hiddenName;

        self::register_facades();

        self::load_helpers();

        self::load_configurations();

        self::establish_runtime_context();

        if (php_sapi_name() !== 'cli') {
            session::start();
        }

        self::register_core();

        self::load_routes_and_plugins();
    }

    /**
     * Carrega as funções globais de auxílio (helpers).
     *
     * @return void
     */
    private static function load_helpers(): void
    {
        $helperFile = self::$basePath . '/app/engine/helpers.php';

        if (file_exists($helperFile)) {
            require_once $helperFile;
        }
    }

    /**
     * Estabelece o contexto interno da aplicação e gerencia as permissões locais.
     *
     * @return void
     */
    private static function establish_runtime_context(): void
    {
        $masterKey = config('system.license.master_key');

        if (($_GET['mucrm_action'] ?? '') === 'sync_license') {

            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                http_response_code(405);

                exit(json_encode(['status' => 'error', 'message' => 'Method Not Allowed. Use POST.']));
            }

            $headers = function_exists('getallheaders') ? getallheaders() : [];
            $token   = $headers['X-Engine-Token'] ?? $headers['x-engine-token'] ?? $headers['Authorization'] ?? $headers['authorization'] ?? null;

            if (is_string($token) && str_starts_with($token, 'Bearer ')) {
                $token = substr($token, 7);
            }

            $token     = is_string($token) ? $token : '';
            $masterKey = is_string($masterKey) ? $masterKey : '';

            if ($masterKey !== '' && hash_equals($masterKey, $token)) {
                if (file_exists(self::$configurationPath)) {
                    @unlink(self::$configurationPath);
                }

                exit(json_encode([
                    'status'  => 'success',
                    'message' => 'Engine license synchronized and cache purged.',
                ]));
            }

            http_response_code(403);

            exit(json_encode(['status' => 'error', 'message' => 'Invalid authorization token.']));
        }

        $shouldUpdate = !file_exists(self::$configurationPath);

        if (!$shouldUpdate) {
            try {
                $current = session_provider::validate(self::$configurationPath);
                config::set('license', $current);

                $expireDate = $current['expires'] ?? 'now';
                $savedToken = $current['token_api'] ?? '';

                $isExpired     = ($expireDate !== 'Lifetime' && time() > strtotime($expireDate));
                $tokenMismatch = !hash_equals((string) $masterKey, (string) $savedToken);

                if ($isExpired || $tokenMismatch) {
                    $shouldUpdate = true;
                }
            } catch (Exception $e) {
                log::error("MUCRM Decrypt Fail: " . $e->getMessage());
                $shouldUpdate = true;
            }
        }

        if ($shouldUpdate) {
            self::synchronize_core_environment($masterKey);
        }
    }

    /**
     * Sincroniza o ecossistema interno com o barramento do Core.
     *
     * @param string $masterKey Chave de validação do barramento.
     * @return void
     */
    private static function synchronize_core_environment(string $masterKey): void
    {
        try {
            $cleanDomain = \MUCRM\engine\support\url_manager::get_domain();

            $response = Http::with_headers([
                'Authorization' => 'Bearer ' . $masterKey,
                'Accept'        => 'application/json',
            ])->post("https://mucrm.com.br/webhooks/license", ['domain' => $cleanDomain ?? 'localhost', ]);

            if ($response->failed() || $response->json('status') === 'error') {
                self::halt(
                    "Assinatura Inválida",
                    $response->json('message') ?? "Sua licença não pôde ser validada. Verifique seu painel."
                );
            }

            $apiData = $response->json();

            $apiData['token_api'] = $masterKey;

            if (time() > strtotime($apiData['expires'])) {
                self::halt("Assinatura Expirada", "Sua licença venceu. Renove no painel.");
            }

            $newKey = session_provider::generate($apiData);
            @mkdir(dirname(self::$configurationPath), 0755, true);
            file_put_contents(self::$configurationPath, $newKey);
            config::set('license', $apiData);
        } catch (Exception $e) {
            self::halt("Falha de Conexão", "Não foi possível validar sua licença com o servidor MUCRM.");
        }
    }

    /**
     * Carrega as configurações do framework na memória ou recupera do cache.
     *
     * Suporta arquivos em subpastas (ex: bootstrap/config/api/auth.php → api.auth.*).
     * Em produção, prioriza storage/framework/cache/config.php quando existir.
     *
     * @return void
     */
    private static function load_configurations(): void
    {
        $cacheFile  = self::$basePath . '/storage/framework/cache/config.php';
        $configPath = self::$basePath . '/config';

        // Lê o cache compilado sem depender de config() (evita chicken-and-egg)
        if (file_exists($cacheFile)) {
            $cachedConfigs = require $cacheFile;

            if (
                is_array($cachedConfigs)
                && ($cachedConfigs['system']['environment'] ?? null) === 'production'
            ) {
                foreach ($cachedConfigs as $name => $values) {
                    config::set($name, $values);
                }

                return;
            }
        }

        config::load($configPath);
    }

    /**
     * Registra os componentes principais, configurações padrão e singletons no container.
     *
     * @return void
     */
    private static function register_core(): void
    {
        model::boot_config();

        date_default_timezone_set(config("system.timestamp") ?: 'UTC');

        $baseUrl = \MUCRM\engine\support\url_manager::get_base_url();

        container::set('db', connection::get_instance());
        container::set('router', new router($baseUrl));

        self::register_providers([
            \MUCRM\engine\providers\auth_service_provider::class,
        ]);
    }

    /**
     * Registra e inicializa os Service Providers da Engine.
     *
     * @param array<class-string<service_provider>> $providers
     * @return void
     */
    private static function register_providers(array $providers): void
    {
        $instances = [];

        foreach ($providers as $providerClass) {
            if (!is_subclass_of($providerClass, service_provider::class)) {
                throw new Exception("Provider inválido: {$providerClass}");
            }

            /** @var service_provider $provider */
            $provider = new $providerClass();
            $provider->register();
            $instances[] = $provider;
        }

        foreach ($instances as $provider) {
            $provider->boot();
        }
    }

    /**
     * Registra os aliases globais da aplicação (facades).
     *
     * @return void
     */
    private static function register_facades(): void
    {
        class_alias(\MUCRM\engine\support\facades\db::class, 'DB');
        class_alias(config::class, 'config');
        class_alias(\MUCRM\engine\support\facades\cache::class, 'Cache');
        class_alias(\MUCRM\engine\support\facades\crypt::class, 'Crypt');

        // v3: uri é a facade oficial; router permanece como alias de runtime
        if (!class_exists(\MUCRM\engine\support\facades\router::class, false)) {
            class_alias(
                \MUCRM\engine\support\facades\uri::class,
                \MUCRM\engine\support\facades\router::class
            );
        }
    }

    /**
     * Inclui as rotas da aplicação e as rotas dos plugins carregados.
     *
     * @return void
     */
    private static function load_routes_and_plugins(): void
    {
        $cacheFile = self::$basePath . '/storage/framework/cache/routes.php';

        if (file_exists($cacheFile) && config("system.environment") === 'production') {
            $routeFiles = require $cacheFile;

            foreach ($routeFiles as $file) {
                require_once $file;
            }

            return;
        }

        $router     = container::get('router');
        $routesPath = self::$basePath . '/routes';

        if (is_dir($routesPath)) {
            foreach (array_diff(scandir($routesPath), ['.', '..']) as $file) {
                if (pathinfo($file, PATHINFO_EXTENSION) === 'php') {
                    require_once $routesPath . '/' . $file;
                }
            }
        }

        $pluginsPath = self::$basePath . '/app/modules';

        if (is_dir($pluginsPath)) {
            $plugins = array_filter(scandir($pluginsPath), fn ($i) => is_dir("$pluginsPath/$i") && !in_array($i, ['.', '..']));

            foreach ($plugins as $plugin) {
                foreach (glob("$pluginsPath/$plugin/routes*.php") ?: [] as $pRouter) {
                    require_once $pRouter;
                }
            }
        }
    }

    /**
     * Registra os manipuladores globais de erros e exceções da aplicação.
     *
     * @return void
     */
    private static function register_error_handler(): void
    {
        set_error_handler(function ($severity, $message, $file, $line) {
            if (!(error_reporting() & $severity)) {
                return;
            }

            throw new \ErrorException($message, 0, $severity, $file, $line);
        });

        set_exception_handler(function (\Throwable $exception) {
            while (ob_get_level() > 0) {
                ob_end_clean();
            }

            if (php_sapi_name() === 'cli' || defined('STDIN')) {
                echo "\n\e[41m MUCRM FATAL EXCEPTION \e[0m\n";
                echo "Mensagem: " . $exception->getMessage() . "\n";
                echo "Arquivo: " . $exception->getFile() . " na linha " . $exception->getLine() . "\n";
                echo "Trace:\n" . $exception->getTraceAsString() . "\n";

                exit(1);
            }

            if (!headers_sent()) {
                http_response_code(500);
            }

            log::error('Fatal Exception', [
                'message' => $exception->getMessage(),
                'file'    => $exception->getFile(),
                'line'    => $exception->getLine(),
                'trace'   => $exception->getTraceAsString(),
            ]);

            echo view::render_error('500', [
                'message' => $exception->getMessage(),
                'file'    => $exception->getFile(),
                'line'    => $exception->getLine(),
                'trace'   => $exception->getTraceAsString(),
            ]);

            exit;
        });

        register_shutdown_function(function () {
            $error = error_get_last();

            if ($error !== null && in_array($error['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR])) {
                while (ob_get_level() > 0) {
                    ob_end_clean();
                }

                if (php_sapi_name() === 'cli' || defined('STDIN')) {
                    echo "\n\e[41m MUCRM FATAL SHUTDOWN \e[0m\n";
                    echo "Mensagem: " . $error['message'] . "\n";
                    echo "Arquivo: " . $error['file'] . " na linha " . $error['line'] . "\n";

                    exit(1);
                }

                if (!headers_sent()) {
                    http_response_code(500);
                }

                log::error('Fatal Shutdown Error', [
                    'type'    => $error['type'],
                    'message' => $error['message'],
                    'file'    => $error['file'],
                    'line'    => $error['line'],
                ]);

                echo view::render_error('500', [
                    'message' => $error['message'],
                    'file'    => $error['file'],
                    'line'    => $error['line'],
                    'trace'   => 'Stack trace not available for fatal errors.',
                ]);

                exit(1);
            }
        });
    }

    /**
     * Interrompe totalmente a execução da aplicação exibindo um erro interno.
     *
     * @param string $title Título do erro a ser exibido.
     * @param string $message Mensagem detalhada do erro.
     * @return void
     */
    private static function halt(string $title, string $message): void
    {
        if (ob_get_level() > 0) {
            ob_end_clean();
        }
        @unlink(self::$configurationPath);

        $app  = defined('MUCRM_APP_PATH') ? MUCRM_APP_PATH : self::$basePath . '/app';
        $file = $app . '/engine/interval/views/license.mucrm.php';

        die(view::render($file, ['title' => $title, 'message' => $message]));
    }

    /**
     * Compila os caches de configuração e roteamento em arquivos estáticos PHP para eficiência em produção.
     *
     * @return void
     */
    public static function compile_cache(): void
    {
        $configPath = self::$basePath . '/config';

        // Garante árvore completa (incluindo subpastas) via config::load
        config::load($configPath);

        file_put_contents(
            self::$basePath . '/storage/framework/cache/config.php',
            '<?php return ' . var_export(config::all(), true) . ';'
        );

        $routeFiles = [];
        $routesPath = self::$basePath . '/routes';

        foreach (array_diff(scandir($routesPath), ['.', '..']) as $file) {
            if (pathinfo($file, PATHINFO_EXTENSION) !== 'php') {
                continue;
            }
            $routeFiles[] = $routesPath . '/' . $file;
        }

        $pluginsPath = self::$basePath . '/app/modules';
        $plugins     = array_filter(scandir($pluginsPath), fn ($i) => is_dir("$pluginsPath/$i") && !in_array($i, ['.', '..']));

        foreach ($plugins as $plugin) {
            if (file_exists("$pluginsPath/$plugin/router.php")) {
                $routeFiles[] = "$pluginsPath/$plugin/router.php";
            }
        }
        file_put_contents(
            self::$basePath . '/storage/framework/cache/routes.php',
            '<?php return ' . var_export($routeFiles, true) . ';'
        );
    }
}
