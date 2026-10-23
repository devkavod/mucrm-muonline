import { useEffect, useRef, useState } from 'react'
import { usePage } from '@inertiajs/react'
import { src } from '@mucrm/asset'
import { route } from '@mucrm/route'
import { Section } from '@theme/components/Section'
import { rows } from '@theme/lib/list'

const cardWidth = 122

const backgrounds = {
    blue: 'bg-[#1a2332]',
    purple: 'bg-[#241a32]',
    pink: 'bg-[#321a28]',
    red: 'bg-[#321a1a]',
    gold: 'bg-[#322a14]',
}

const glows = {
    blue: 'bg-gradient-to-t from-blue-600/50 to-transparent',
    purple: 'bg-gradient-to-t from-purple-600/50 to-transparent',
    pink: 'bg-gradient-to-t from-pink-500/50 to-transparent',
    red: 'bg-gradient-to-t from-red-600/50 to-transparent',
    gold: 'bg-gradient-to-t from-amber-400/50 to-transparent',
}

const bars = {
    blue: 'bg-blue-500',
    purple: 'bg-purple-500',
    pink: 'bg-pink-500',
    red: 'bg-red-500',
    gold: 'bg-amber-400',
}

const labels = {
    gold: 'text-amber-400',
    red: 'text-red-400',
    pink: 'text-pink-400',
    purple: 'text-purple-400',
    blue: 'text-blue-400',
}

function waitFrames(count) {
    return new Promise((resolve) => {
        const step = () => {
            count -= 1
            if (count <= 0) {
                resolve()
                return
            }
            requestAnimationFrame(step)
        }
        requestAnimationFrame(step)
    })
}

export default function Roulette({ prizes, cost, coin_name, balance }) {
    const { auth, csrf_token } = usePage().props
    const list = rows(prizes)
    const viewport = useRef(null)
    const pending = useRef(null)
    const spinningRef = useRef(false)
    const [reel, setReel] = useState([])
    const [offset, setOffset] = useState(0)
    const [spinning, setSpinning] = useState(false)
    const [busy, setBusy] = useState(false)
    const [message, setMessage] = useState('Clique para abrir a caixa!')
    const [error, setError] = useState(false)
    const [coins, setCoins] = useState(Number(balance || 0))
    const logged = Boolean(auth?.user)
    const fallback = src('images/icon.png')

    function pick() {
        return list[Math.floor(Math.random() * list.length)]
    }

    function center(items) {
        const width = viewport.current?.clientWidth || 700
        const mid = Math.floor(items.length / 2)
        setOffset((width / 2) - (mid * cardWidth) - (cardWidth / 2))
    }

    useEffect(() => {
        if (!list.length) {
            return undefined
        }

        const idle = Array.from({ length: 40 }, pick)
        setReel(idle)
        const frame = requestAnimationFrame(() => center(idle))

        return () => cancelAnimationFrame(frame)
    }, [list.length])

    function finish() {
        if (!spinningRef.current || !pending.current) {
            return
        }

        setMessage(`Parabéns! Você ganhou: ${pending.current.nome}`)
        setError(false)
        spinningRef.current = false
        setSpinning(false)
        setBusy(false)
        pending.current = null
    }

    function onSpinEnd(event) {
        if (event.target !== event.currentTarget || event.propertyName !== 'transform') {
            return
        }

        finish()
    }

    async function animate(data) {
        const winner = list.find((prize) => prize.id === data.prize_id) || {
            id: data.prize_id,
            name: data.nome,
            image: data.imagem,
            rarity: data.rarity,
        }
        const total = 60
        const winIndex = 45 + Math.floor(Math.random() * 5)
        const items = Array.from({ length: total }, (_, index) => (index === winIndex ? winner : (pick() || winner)))

        spinningRef.current = false
        setSpinning(false)
        setReel(items)
        setOffset(0)
        await waitFrames(2)

        const width = viewport.current?.clientWidth || 700
        const jitter = (Math.random() * 40) - 20
        spinningRef.current = true
        setSpinning(true)
        await waitFrames(2)
        setOffset((width / 2) - (winIndex * cardWidth) - (cardWidth / 2) + jitter)
    }

    async function spin() {
        if (busy || spinning || !logged || !list.length) {
            return
        }

        setBusy(true)
        setError(false)
        setMessage('Sorteando prêmio...')
        pending.current = null

        try {
            const response = await fetch(route('plugins.roulette.spin'), {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    Accept: 'application/json',
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'X-CSRF-TOKEN': csrf_token,
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: `_token=${encodeURIComponent(csrf_token || '')}`,
            })
            const data = await response.json()

            if (!data.sucesso) {
                setMessage(data.mensagem || 'Não foi possível girar.')
                setError(true)
                setBusy(false)
                return
            }

            if (typeof data.balance === 'number') {
                setCoins(data.balance)
            }

            pending.current = data
            setMessage('Abrindo...')
            await animate(data)
        } catch {
            setMessage('Falha na comunicação com o servidor.')
            setError(true)
            spinningRef.current = false
            setSpinning(false)
            setBusy(false)
            pending.current = null
        }
    }

    return (
        <Section title="Roleta da Sorte">
            <div className="space-y-6 p-4">
                <div className="flex flex-wrap items-center justify-between gap-3 rounded border border-zinc-800 bg-zinc-900/50 p-4">
                    <p className="text-xs font-semibold text-zinc-400">Custo por giro: <span className="font-bold text-zinc-100">{cost} {coin_name}</span></p>
                    {logged ? (
                        <p className="text-xs font-semibold text-zinc-400">Saldo: <span className="font-bold text-emerald-400">{coins} {coin_name}</span></p>
                    ) : <p className="text-xs font-semibold text-zinc-500">Faça login no painel para girar</p>}
                </div>

                <div
                    ref={viewport}
                    className="relative mx-auto max-w-lg overflow-hidden rounded border border-zinc-800 bg-[#0e0f12] py-6"
                    style={{ maskImage: 'linear-gradient(to right, transparent, black 12%, black 88%, transparent)', WebkitMaskImage: 'linear-gradient(to right, transparent, black 12%, black 88%, transparent)' }}
                >
                    <div className="pointer-events-none absolute top-0 bottom-0 left-1/2 z-20 w-0.5 -translate-x-1/2 bg-[#f0d55c] shadow-[0_0_12px_rgba(240,213,92,0.8)]">
                        <span className="absolute -top-1 left-1/2 h-0 w-0 -translate-x-1/2 border-x-[6px] border-t-[8px] border-x-transparent border-t-[#f0d55c]" />
                        <span className="absolute -bottom-1 left-1/2 h-0 w-0 -translate-x-1/2 border-x-[6px] border-b-[8px] border-x-transparent border-b-[#f0d55c]" />
                    </div>
                    <div
                        className="flex will-change-transform"
                        onTransitionEnd={onSpinEnd}
                        style={{ transform: `translateX(${offset}px)`, transition: spinning ? 'transform 6s cubic-bezier(0.12, 0.75, 0.08, 1)' : 'none' }}
                    >
                        {reel.map((prize, index) => {
                            const rarity = prize?.rarity || 'blue'

                            return (
                                <article key={`${prize?.id}-${index}`} className={`relative mx-1.5 flex h-[140px] w-[110px] shrink-0 flex-col items-center justify-end overflow-hidden rounded-sm border border-black/40 ${backgrounds[rarity] || backgrounds.blue}`}>
                                    <div className={`absolute inset-0 opacity-40 ${glows[rarity] || glows.blue}`} />
                                    <img src={prize?.image || fallback} alt={prize?.name || ''} className="relative z-10 mb-3 h-16 w-16 object-contain drop-shadow-lg" />
                                    <div className={`relative z-10 h-1.5 w-full ${bars[rarity] || bars.blue}`} />
                                </article>
                            )
                        })}
                    </div>
                </div>

                <div className="flex flex-col items-center gap-3">
                    <button
                        type="button"
                        disabled={busy || spinning || !logged || !list.length}
                        onClick={spin}
                        className="rounded bg-zinc-100 px-8 py-3 text-sm font-bold uppercase tracking-wider text-zinc-950 hover:bg-white disabled:cursor-not-allowed disabled:opacity-50"
                    >
                        {spinning ? 'Abrindo...' : busy ? 'Sorteando...' : 'Abrir Caixa'}
                    </button>
                    <p className={`text-center text-xs font-semibold uppercase tracking-wider ${error ? 'text-rose-400' : 'text-zinc-500'}`}>{message}</p>
                </div>

                {list.length ? (
                    <div>
                        <h3 className="mb-4 flex items-center gap-2 font-semibold text-zinc-100">
                            <span className="h-4 w-1 rounded-full bg-zinc-500" />
                            Possíveis prêmios
                        </h3>
                        <div className="grid grid-cols-2 gap-3 sm:grid-cols-3 md:grid-cols-5">
                            {list.map((prize) => (
                                <article key={prize.id} className="flex flex-col items-center rounded border border-zinc-800 bg-zinc-900/40 p-3 hover:border-zinc-600">
                                    <img src={prize.image || fallback} alt={prize.name} className={`mb-2 h-12 w-12 object-contain ${prize.image ? '' : 'opacity-40'}`} />
                                    <span className="text-center text-[10px] font-bold uppercase tracking-widest text-zinc-400">{prize.name}</span>
                                    <span className={`mt-1 text-[9px] font-bold uppercase ${labels[prize.rarity] || labels.blue}`}>{prize.rarity}</span>
                                </article>
                            ))}
                        </div>
                    </div>
                ) : (
                    <p className="rounded border border-dashed border-zinc-800 py-12 text-center text-sm text-zinc-600">Nenhum prêmio configurado ainda.</p>
                )}
            </div>
        </Section>
    )
}
