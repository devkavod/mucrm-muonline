declare function route(
    name: string,
    params?: Record<string, string | number | boolean | null | undefined>,
): string

/**
 * Integração Vue: helper padrão de URLs (mesmo resultado de route()).
 * Registrado em app.js (global e globalProperties). A integração React usa route().
 */
declare function to(
    name: string,
    params?: Record<string, string | number | boolean | null | undefined>,
): string
