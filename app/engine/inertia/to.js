import { route } from './route.js'

/**
 * Helper padrão de URLs da integração Vue: to('nome.da.rota', { params }).
 *
 * Mesmo comportamento de route() — que continua disponível —, com o nome usado
 * no PHP (to()). Parâmetros que existem no padrão da rota preenchem o caminho;
 * os demais viram query string:
 *
 *   to('profile.show', { type: 'char', name: 'MagoX' })  // /profile/char/MagoX
 *   to('rankings', { page: 2 })                           // /rankings?page=2
 *
 * Este módulo é importado por app.js antes do tema, então o global existe
 * inclusive para código de nível de módulo dos layouts.
 */
export function to(name, params = {}) {
    return route(name, params)
}

globalThis.to = to
