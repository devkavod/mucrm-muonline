<?php

namespace MUCRM\engine\support;

class str
{
    /**
     * Gera um UUID (version 4)
     */
    public static function uuid(): string
    {
        $data = random_bytes(16);

        $data[6] = chr(ord($data[6]) & 0x0f | 0x40);

        $data[8] = chr(ord($data[8]) & 0x3f | 0x80);

        return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($data), 4));
    }

    /**
     * Gera um slug a partir de um texto.
     * * @param string $text O texto original (ex: título de um item).
     * @param string $divider Caractere separador (padrão: '-').
     * * @return string O texto convertido em slug.
     */
    public static function slugfy(string $text, string $divider = '-'): string
    {
        // Converte acentos para ASCII e passa para minúsculo
        // Ex: "Água" -> "agua"
        $text = \transliterator_transliterate('Any-Latin; Latin-ASCII; Lower()', $text);

        // Remove qualquer caractere que não seja letra, número ou espaço
        $text = preg_replace('~[^\\pL\d\s]+~u', '', $text);

        // Trim (limpa espaços nas pontas)
        $text = trim($text);

        // Troca espaços e hífens múltiplos por um único divisor
        $text = preg_replace('~[\\s-]+~', $divider, $text);

        // Remove divisores que sobraram nas pontas (ex: "-texto-")
        $text = trim($text, $divider);

        // Retorna o texto limpo ou 'n-a' se estiver vazio
        return empty($text) ? 'n-a' : $text;
    }

    /**
     * Gera uma URL absoluta para um arquivo dentro do diretório /public.
     *
     * @param string $file Caminho relativo ao diretório public (ex: 'css/style.css').
     *
     * @return string URL completa para uso em tags <link>, <script> ou <img>.
     */
    public static function asset(string $file): string
    {
        return self::src($file);
    }

    /**
     * Gera uma URL absoluta para um arquivo estático em /public (API v3).
     *
     * @param string $file Caminho relativo ao diretório public (ex: 'css/style.css').
     */
    public static function src(string $file): string
    {
        return rtrim(url_manager::get_base_url(), '/') . '/public/' . ltrim($file, '/');
    }

    /**
     * URL de asset do tema ativo (themes/{theme}/assets/...).
     */
    public static function theme_src(?string $path = null): string
    {
        $theme = config('system.theme');

        if (!$theme) {
            throw new \Exception('MUCRM Error: Nenhum tema configurado em system.theme.');
        }

        return rtrim(url_manager::get_base_url(), '/')
            . '/themes/' . $theme . '/assets/'
            . ltrim((string) $path, '/');
    }

    /**
     * URL de asset de um módulo (app/modules/{Module}/assets/...).
     */
    public static function plugin_src(string $plugin, ?string $path = null): string
    {
        $plugin = trim($plugin);

        if ($plugin === '' || !preg_match('/^[A-Za-z0-9_]+$/', $plugin)) {
            throw new \InvalidArgumentException('MUCRM Error: Nome de plugin inválido para plugin_src().');
        }

        return rtrim(url_manager::get_base_url(), '/')
            . '/app/modules/' . $plugin . '/views/assets/'
            . ltrim((string) $path, '/');
    }

    /**
     * Gera uma URL absoluta para um arquivo dentro de resources/assets.
     *
     * @param string $file Caminho relativo (ex: 'images/logo.png').
     *
     * @return string URL completa baseada no diretório de recursos.
     */
    public static function resource(string $file): string
    {
        return rtrim(url_manager::get_base_url(), '/') . '/public/assets/' . ltrim($file, '/');
    }

    /**
     * Localiza e executa um método de handler de módulo.
     *
     * Formato: module::handler@method (tudo lowercase snake_case)
     * Ex.: plug('post::web@index') → MUCRM\modules\post\handlers\web_handler::index()
     *
     * @param string $target Alvo no formato module::handler@method
     * @param array $args Parâmetros para o método
     * @return mixed Resultado do método ou array vazio se não encontrado
     */
    public static function plug(string $target, array $args = [])
    {
        if (!preg_match(
            '/^([a-z][a-z0-9_]*)::([a-z][a-z0-9_]*(?:\/[a-z][a-z0-9_]*)*)@([a-z][a-z0-9_]*)$/',
            $target,
            $matches
        )) {
            return [];
        }

        [, $module, $handler, $method] = $matches;

        $classes = self::plug_handler_classes($module, $handler);
        $methods = array_unique([$method, self::snake_to_camel($method)]);

        foreach ($classes as $class) {
            if (!class_exists($class)) {
                continue;
            }

            foreach ($methods as $methodName) {
                if (!method_exists($class, $methodName)) {
                    continue;
                }

                $reflection = new \ReflectionMethod($class, $methodName);

                if (!$reflection->isPublic()) {
                    return [];
                }

                if ($reflection->isStatic()) {
                    return forward_static_call_array([$class, $methodName], $args);
                }

                return call_user_func_array([new $class(), $methodName], $args);
            }
        }

        return [];
    }

    /**
     * @return list<string>
     */
    private static function plug_handler_classes(string $module, string $handler): array
    {
        if (str_contains($handler, '/')) {
            $parts     = explode('/', $handler);
            $className = array_pop($parts) . '_handler';
            $subPath   = implode('\\', $parts);

            return [
                "MUCRM\\http\\{$module}\\handlers\\{$subPath}\\{$className}",
                "MUCRM\\modules\\{$module}\\handlers\\{$subPath}\\{$className}",
            ];
        }

        return [
            "MUCRM\\http\\{$module}\\handlers\\{$handler}_handler",
            "MUCRM\\modules\\{$module}\\handlers\\{$handler}_handler",
            "MUCRM\\modules\\{$module}\\handlers\\web\\{$handler}_handler",
            "MUCRM\\modules\\{$module}\\handlers\\admin\\{$handler}_handler",
        ];
    }

    private static function snake_to_camel(string $value): string
    {
        if (!str_contains($value, '_')) {
            return $value;
        }

        return lcfirst(str_replace('_', '', ucwords($value, '_')));
    }
}
