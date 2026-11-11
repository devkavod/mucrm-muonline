import { money, rows } from '../../lib/list'

/**
 * O backend manda grupos [{title, rankings}] (estilos table/compact)
 * ou um único bloco {rankings} com o primeiro de cada categoria (estilo box).
 * No estilo box cada linha vira um quadro próprio com o título do ranking.
 */
export function boardsOf(payload) {
    if (Array.isArray(payload)) {
        return payload
            .filter((group) => group && group.rankings)
            .map((group) => ({ title: group.title || 'Ranking', list: rows(group.rankings) }))
    }

    if (payload && typeof payload === 'object' && payload.rankings) {
        return rows(payload.rankings).map((rank) => ({ title: rank.title || 'Ranking', list: [rank] }))
    }

    return []
}

export function isGuild(rank) {
    return rank?.type !== 'char'
}

export function nameOf(rank) {
    return isGuild(rank) ? rank.guild : rank.name
}

export function profileOf(rank) {
    return to('profile.show', { type: isGuild(rank) ? 'guild' : 'char', name: nameOf(rank) })
}

export function scoreOf(value) {
    return value !== null && value !== '' && !Number.isNaN(Number(value)) ? money(value) : value
}

export const medal = ['text-blue-300', 'text-zinc-200', 'text-[#d08a4e]']
