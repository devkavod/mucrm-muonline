import { computed, onMounted, onUnmounted, shallowRef, toValue, watch } from 'vue'

const daysOfWeek = ['domingo', 'segunda', 'terça', 'quarta', 'quinta', 'sexta', 'sábado']

function nowInBrasilia() {
    const now = new Date()
    const utc = now.getTime() + now.getTimezoneOffset() * 60000

    return new Date(utc - 3 * 3600000)
}

function toSeconds(hours, minutes, seconds = 0) {
    return hours * 3600 + minutes * 60 + seconds
}

function formatCountdown(diff, includeDays = false) {
    const days = Math.floor(diff / 86400)
    let rest = diff % 86400
    const hours = Math.floor(rest / 3600)
    rest %= 3600
    const minutes = Math.floor(rest / 60)
    const seconds = rest % 60

    if (includeDays && days > 0) {
        return `${days}d ${hours}h ${minutes}m ${seconds}s`
    }

    return `${hours}:${String(minutes).padStart(2, '0')}:${String(seconds).padStart(2, '0')}`
}

function parseTime(value) {
    const text = String(Array.isArray(value) ? value[0] : value ?? '00:00')
    const [hours, minutes] = text.split(':')

    return [Number(hours) || 0, Number(minutes) || 0]
}

/** "9:5" ou ["09:05"] → "09:05". */
function clock(value) {
    const [hours, minutes] = parseTime(value)

    return `${String(hours).padStart(2, '0')}:${String(minutes).padStart(2, '0')}`
}

function activeEvents(list) {
    return (Array.isArray(list) ? list : []).filter((event) => event && event.active !== false && Array.isArray(event.times) && event.times.length > 0)
}

function compute(daily, weekly) {
    const now = nowInBrasilia()
    const current = toSeconds(now.getHours(), now.getMinutes(), now.getSeconds())
    const currentDay = now.getDay()

    const dailyList = activeEvents(daily).map((event) => {
        let diff = null
        let at = event.times[0]

        for (const time of event.times) {
            const [hours, minutes] = parseTime(time)
            const eventTime = toSeconds(hours, minutes)

            if (eventTime > current) {
                diff = eventTime - current
                at = time
                break
            }
        }

        if (diff === null) {
            const [hours, minutes] = parseTime(event.times[0])
            diff = toSeconds(hours, minutes) + 86400 - current
        }

        return {
            name: event.name,
            kind: 'daily',
            at: clock(at),
            times: event.times.map(clock),
            countdown: formatCountdown(diff),
            diff,
        }
    })

    const weeklyList = activeEvents(weekly)
        .filter((event) => Array.isArray(event.days) && event.days.length > 0)
        .map((event) => {
            const days = event.days.map(Number)
            const nextEventDay = days.find((day) => day >= currentDay) ?? days[0]
            const dayDiff = nextEventDay >= currentDay ? nextEventDay - currentDay : 7 - (currentDay - nextEventDay)
            const nextDate = new Date(now)
            const [hours, minutes] = parseTime(event.times[0])

            nextDate.setDate(now.getDate() + dayDiff)
            nextDate.setHours(hours, minutes, 0, 0)

            let diff = Math.floor((nextDate - now) / 1000)

            if (diff < 0) {
                diff += 7 * 86400
            }

            return {
                name: event.name,
                kind: 'weekly',
                at: clock(event.times[0]),
                times: event.times.map(clock),
                days: days.map((day) => daysOfWeek[day] || ''),
                dayName: daysOfWeek[nextEventDay] || '',
                countdown: formatCountdown(diff, true),
                diff,
            }
        })

    return { dailyList, weeklyList }
}

/**
 * Aceita valores simples, refs ou getters (toValue).
 * Retorna refs computadas: dailyList e weeklyList.
 */
export function useEventClock(daily, weekly) {
    const lists = shallowRef(compute(toValue(daily), toValue(weekly)))
    let timer = null

    const tick = () => {
        lists.value = compute(toValue(daily), toValue(weekly))
    }

    onMounted(() => {
        tick()
        timer = window.setInterval(tick, 1000)
    })

    onUnmounted(() => {
        if (timer !== null) {
            window.clearInterval(timer)
            timer = null
        }
    })

    watch(() => [toValue(daily), toValue(weekly)], tick)

    return {
        dailyList: computed(() => lists.value.dailyList),
        weeklyList: computed(() => lists.value.weeklyList),
    }
}
