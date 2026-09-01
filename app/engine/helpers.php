<?php

use MUCRM\engine\eloquent\relations\collection;

/**
 * Recupera o valor de um campo enviado no POST anterior (Flash Data).
 * Útil para manter formulários preenchidos após erros de validação.
 *
 * @param string $field O nome do campo.
 * @param mixed $default O valor padrão caso não exista.
 * @return mixed
 */
function old(string $field, $default = "")
{
    return $_SESSION['__old_post'][$field] ?? $default;
}

/**
 * Singleton Helper para a classe Request.
 * Permite acessar inputs diretamente: request('email') ou o objeto: request().
 *
 * @param string|null $key A chave do input.
 * @param mixed $default Valor padrão caso o input não exista.
 * @return \MUCRM\engine\support\request|mixed
 */
function request($key = null, $default = null)
{
    static $instance = null;

    if (is_null($instance)) {
        $instance = new \MUCRM\engine\support\request();
    }

    if (!is_null($key)) {
        return $instance->input($key, $default);
    }

    return $instance;
}

/**
 * Resolve e retorna a URL completa de uma rota nomeada (MUCRM v3).
 *
 * @param string $name Nome da rota definida via uri/router.
 * @param array $params Parâmetros dinâmicos para a URL.
 * @return string
 */
if (!function_exists('to')) {
    function to(string $name, array $params = []): string
    {
        return (new \MUCRM\engine\support\url_manager())->route($name, $params);
    }
}

if (!function_exists('route')) {
    function route(string $name, array $params = []): string
    {
        return to($name, $params);
    }
}

/**
 * Atalho v3 para inputs da requisição atual.
 * Sem chave: retorna o objeto Request. Com chave: retorna o input.
 *
 * @param string|null $key
 * @param mixed $default
 * @return \MUCRM\engine\support\request|mixed
 */
function req(?string $key = null, mixed $default = null)
{
    return request($key, $default);
}

/**
 * builder fluente de resposta HTTP (v3).
 * Ex.: res()->status(201)->json(['created' => true]);
 *
 * @return \MUCRM\engine\support\responder
 */
function res(): \MUCRM\engine\support\responder
{
    return new \MUCRM\engine\support\responder();
}

/**
 * Resposta JSON imediata (v3).
 *
 * @param array $data
 * @param int $status
 * @return never
 */
function json(array $data, int $status = 200): never
{
    request()->json($data, $status);
}

/**
 * Acessa os dados do usuário autenticado através de um Guard específico.
 *
 * @param string $guard O driver de autenticação (ex: 'user', 'admin').
 * @return \MUCRM\modules\account\models\user|null
 */
function auth(string $guard = 'user')
{
    return \MUCRM\engine\support\auth\auth::user($guard);
}

/**
 * Verifica rapidamente se existe uma sessão ativa para o Guard informado.
 *
 * @param string $guard
 * @return boolean
 */
function auth_check(string $guard = 'user')
{
    return \MUCRM\engine\support\auth\auth::check($guard);
}

/**
 * Recupera valores de configuração definidos nos arquivos da pasta /config.
 *
 * @param string|null $key Chave de configuração (ex: 'app.name').
 * @return mixed
 */
if (!function_exists('config')) {
    function config(?string $key = null, $default = null)
    {
        return \config::get($key, $default);
    }
}

/**
 * Gera o caminho completo para arquivos estáticos (CSS, JS, Imagens) em /public.
 *
 * @param string|null $path Caminho relativo dentro da pasta public.
 * @return string
 */
function asset(?string $path = null): string
{
    return \MUCRM\engine\support\str::asset((string) $path);
}

/**
 * Alias v3 de asset() — URL de arquivo em /public.
 *
 * @param string|null $path Caminho relativo dentro da pasta public.
 * @return string
 */
function src(?string $path = null): string
{
    return \MUCRM\engine\support\str::src((string) $path);
}

/**
 * Gera o caminho completo para arquivos estáticos (CSS, JS, Imagens).
 *
 * @param string|null $path Caminho relativo dentro da pasta resources.
 * @return string
 */
function resource(?string $path = null): string
{
    return \MUCRM\engine\support\str::resource((string) $path);
}

/**
 * URL de asset do tema ativo (legado — preferir theme_src na v3).
 *
 * @param string|null $path Caminho relativo dentro da pasta assets do tema.
 * @return string
 * @throws \Exception Se nenhum tema estiver configurado.
 */
function theme_asset(?string $path = null): string
{
    return theme_src($path);
}

/**
 * URL de asset do tema ativo (v3).
 * Ex.: theme_src('css/style.css') → themes/{theme}/assets/css/style.css
 *
 * @param string|null $path Caminho relativo (css/..., js/..., images/...).
 * @return string
 * @throws \Exception Se nenhum tema estiver configurado.
 */
function theme_src(?string $path = null): string
{
    return \MUCRM\engine\support\str::theme_src($path);
}

/**
 * URL de asset de um plugin (v3).
 * Ex.: plugin_src('Shop', 'css/style.css') → app/Plugins/Shop/assets/css/style.css
 *
 * @param string $plugin Nome da pasta do plugin (ex: Shop, Roulette, Market).
 * @param string|null $path Caminho relativo (css/..., js/..., images/...).
 * @return string
 */
function plugin_src(string $plugin, ?string $path = null): string
{
    return \MUCRM\engine\support\str::plugin_src($plugin, $path);
}

/**
 * Retorna o caminho absoluto do diretório público no sistema de arquivos.
 *
 * @param string $path Complemento do caminho.
 * @return string
 */
function public_path($path = '')
{
    $basePath = dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . 'public';

    return $basePath . ($path ? DIRECTORY_SEPARATOR . ltrim(str_replace(['\\'], '/', (string) $path), '/') : '');
}

/**
 * Resolve um caminho relativo garantindo que permaneça dentro de public/.
 * Rejeita traversal (..), absolute paths e null-bytes.
 *
 * @param string $path Caminho relativo dentro de public/ (ex: platform/avatar).
 * @param bool $asDirectory Se true, retorna o diretório (cria se necessário quando $createDir=true).
 * @param bool $createDir Cria o diretório destino quando ainda não existe.
 * @return string Caminho absoluto seguro.
 * @throws InvalidArgumentException
 */
function safe_public_path(string $path, bool $asDirectory = true, bool $createDir = false): string
{
    if ($path === '' || str_contains($path, "\0")) {
        throw new InvalidArgumentException('Caminho público inválido.');
    }

    $normalized = str_replace('\\', '/', $path);

    if (str_starts_with($normalized, '/') || preg_match('#^[a-zA-Z]:/#', $normalized)) {
        throw new InvalidArgumentException('Caminho absoluto não permitido em public/.');
    }

    $parts = [];

    foreach (explode('/', $normalized) as $segment) {
        if ($segment === '' || $segment === '.') {
            continue;
        }

        if ($segment === '..') {
            throw new InvalidArgumentException('Path traversal bloqueado.');
        }

        $parts[] = $segment;
    }

    $base     = dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . 'public';
    $realBase = realpath($base);

    if ($realBase === false) {
        throw new InvalidArgumentException('Diretório public/ indisponível.');
    }

    $candidate = $realBase . DIRECTORY_SEPARATOR . implode(DIRECTORY_SEPARATOR, $parts);

    if ($asDirectory) {
        if (!is_dir($candidate)) {
            if (!$createDir) {
                throw new InvalidArgumentException('Diretório de destino inexistente.');
            }

            if (!mkdir($candidate, 0755, true) && !is_dir($candidate)) {
                throw new InvalidArgumentException('Falha ao criar diretório em public/.');
            }
        }

        $resolved = realpath($candidate);

        if ($resolved === false || ($resolved !== $realBase && !str_starts_with($resolved, $realBase . DIRECTORY_SEPARATOR))) {
            throw new InvalidArgumentException('Destino fora de public/.');
        }

        return $resolved;
    }

    $parent = dirname($candidate);
    $file   = basename($candidate);

    if (!is_dir($parent)) {
        if (!$createDir) {
            throw new InvalidArgumentException('Diretório pai inexistente.');
        }

        if (!mkdir($parent, 0755, true) && !is_dir($parent)) {
            throw new InvalidArgumentException('Falha ao criar diretório pai em public/.');
        }
    }

    $realParent = realpath($parent);

    if ($realParent === false || ($realParent !== $realBase && !str_starts_with($realParent, $realBase . DIRECTORY_SEPARATOR))) {
        throw new InvalidArgumentException('Destino fora de public/.');
    }

    return $realParent . DIRECTORY_SEPARATOR . $file;
}

/**
 * Retorna o caminho absoluto do diretório inicial no sistema de arquivos.
 *
 * @param string $path Complemento do caminho.
 * @return string
 */
if (!function_exists('base_path')) {
    function base_path(string $path = '')
    {
        $basePath = defined('MUCRM_BASE_PATH')
            ? MUCRM_BASE_PATH
            : dirname(__DIR__, 3);

        $path = ltrim(str_replace('\\', '/', (string) $path), '/');

        return $path === '' ? $basePath : $basePath . '/' . $path;
    }
}

/**
 * Helper global para disparar ações através dos handlers de módulo.
 *
 * Formato: plug('post::web@index')
 *
 * @param string $target module::handler@method (lowercase snake_case)
 * @param array $args Parâmetros para o método
 * @return mixed Retorna o resultado do método chamado
 */
function plug(string $target, array $args = [])
{
    return \MUCRM\engine\support\str::plug($target, $args);
}

/**
 * Gera a tag <title> da página com base na sessão ou no nome do servidor.
 *
 * @param string|null $title Título da página (opcional).
 * @return string Tag HTML <title> formatada.
 */
function title(?string $title = null): string
{
    $title = $_SESSION['__page_title'] ?? $title;

    $finalTitle = $title ? "{$title}" : config("app.server.name");

    $finalTitle = htmlspecialchars($finalTitle, ENT_QUOTES, 'UTF-8');

    return $finalTitle;
}

/**
 * Gera o conteúdo da tag <meta name="description"> para SEO e Open Graph.
 *
 * @param string|null $description Descrição de fallback.
 * @return string Descrição formatada e escapada contra XSS.
 */
function description(?string $description = null): string
{
    $description = $_SESSION['__page_description'] ?? $description;

    $finalDescription = $description ? htmlspecialchars($description, ENT_QUOTES, 'UTF-8') : "MUCRM: engine, ui e script de web.";

    return $finalDescription;
}

/**
 * Gera a URL da imagem de destaque para tags Open Graph (og:image) ou Twitter Cards.
 *
 * @param string|null $image URL ou caminho da imagem.
 * @return string Caminho da imagem final, protegida por scape.
 */
function image(?string $image = null): string
{
    $image = $_SESSION['__page_image'] ?? $image;

    $finalImage = $image ? htmlspecialchars($image, ENT_QUOTES, 'UTF-8') : asset('images/og-default.jpg');

    return $finalImage;
}

/**
 * Helper global para a classe Session.
 * Sem argumentos: retorna um proxy para encadear métodos (session()->get(), session()->set(), etc).
 * Com argumento: atalho para session()->get($key).
 *
 * @param string|null $key Chave da sessão (opcional).
 * @param mixed $default Valor padrão caso a chave não exista.
 * @return mixed
 */
function session(?string $key = null, $default = null)
{
    if (!is_null($key)) {
        return \MUCRM\engine\support\session::get($key, $default);
    }

    return new class() {
        public function get(string $key, ?string $default = null)
        {
            return \MUCRM\engine\support\session::get($key, $default);
        }

        public function set(string $key, mixed $value): void
        {
            \MUCRM\engine\support\session::set($key, $value);
        }

        public function has(string $key): bool
        {
            return \MUCRM\engine\support\session::has($key);
        }

        public function forget(string $key): void
        {
            \MUCRM\engine\support\session::forget($key);
        }

        public function token(): string
        {
            return \MUCRM\engine\support\session::token();
        }

        public function regenerate(): void
        {
            \MUCRM\engine\support\session::regenerate();
        }

        public function destroy(): void
        {
            \MUCRM\engine\support\session::destroy();
        }
    };
}

/**
 * Valida o plugin e interrompe a execução se não houver licença.
 *
 * @param string $pluginName Nome do plugin (ex: 'webshop')
 * @param array $messages Array de mensagens com 'title' e 'message' (opcional)
 * @return void
 */
function authorize_plugin(string $pluginName, array $messages = [])
{
    $title   = $messages['title'] ?? "Módulo Bloqueado";
    $message = $messages['message'] ?? "Este recurso não está disponível na sua licença atual.";

    if (!\MUCRM\engine\support\session_provider::has_feature($pluginName)) {
        while (ob_get_level() > 0) {
            ob_end_clean();
        }

        http_response_code(403);

        die(\MUCRM\engine\template\view::render("license", [
            'title'   => $title,
            'message' => $message,
        ]));
    }
}

if (!function_exists('collect')) {
    /**
     * Cria uma nova coleção a partir de qualquer dado.
     * * @param mixed $items
     * @return Collection
     */
    function collect(mixed $items = []): Collection
    {
        return new Collection($items);
    }
}

if (!function_exists('view')) {
    /**
     * Renderiza uma view com suporte completo ao ciclo de vida e layouts do FController.
     * Aceita omitir os dados e passar o layout direto no segundo parâmetro.
     *
     * @param string $view Caminho da view (ex: 'site.sobre')
     * @param array|string $data Dados passados para a view OU o próprio layout
     * @param string $layout Layout customizado
     * @return \MUCRM\engine\foundation\f_controller
     */
    function view(string $view, $data = [], string $layout = 'layout-default'): \MUCRM\engine\foundation\f_controller
    {
        if (is_string($data)) {
            $layout = $data; // O que tava em data na verdade é o layout
            $data   = [];      // E os dados ficam vazios para não quebrar
        }

        // Criamos a classe anônima injetando o layout correto
        $anonymousController = new class($layout) extends \MUCRM\engine\foundation\f_controller {
            public function __construct(string $layout)
            {
                $this->viewLayout = $layout;
            }

            public function make_view(string $view, array $data)
            {
                return $this->view($view, $data);
            }
        };

        return call_user_func([$anonymousController, 'make_view'], $view, $data);
    }
}

if (!function_exists('cache')) {
    /**
     * Acesso ao CacheManager.
     * Sem argumentos: retorna o store default.
     * Com string: Cache::store($name) / contexto isolado.
     *
     * @param string|null $store Nome do store/contexto (opcional).
     * @return \MUCRM\engine\cache\file_cache
     */
    function cache(?string $store = null): \MUCRM\engine\cache\file_cache
    {
        return \MUCRM\engine\cache\cache_manager::store($store ?? 'default');
    }
}
