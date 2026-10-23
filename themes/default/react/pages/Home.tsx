import { useEffect, useState } from 'react'
import { Link, useForm, usePage } from '@inertiajs/react'
import { route } from '@mucrm/route'
import { Mark, Section } from '../components/Section'
import { ItemTip, bindTip, fenrirTone, itemFlags } from '../components/ItemTip'
import { itemImage, itemName, media, money, portrait, rows, when } from '../lib/list'

const resets = new Intl.NumberFormat('pt-BR')

function Slider({ slides }) {
    const list = rows(slides)
    const [active, setActive] = useState(0)
    const { app } = usePage().props

    useEffect(() => {
        if (list.length < 2) {
            return undefined
        }

        const timer = window.setInterval(() => setActive((current) => (current + 1) % list.length), 6000)

        return () => window.clearInterval(timer)
    }, [list.length])

    if (!list.length) {
        return null
    }

    const slide = list[active]

    return (
        <div className="group relative h-72 w-full overflow-hidden border border-zinc-800 bg-zinc-900">
            <img src={media(app.url, `platform/sliders/${slide.image}`)} alt="" className="h-full w-full object-cover opacity-60" />
            <div className="absolute inset-0 flex flex-col justify-end bg-gradient-to-t from-zinc-950 via-transparent to-transparent p-8">
                <div className="flex items-center justify-between gap-2">
                    <p className="mt-2 max-w-md text-sm text-zinc-400">{slide.description}</p>
                    {slide.url ? <a href={slide.url} className="inline-flex rounded-full bg-white/90 px-3 py-1 text-xs font-semibold text-zinc-900">Saiba Mais</a> : null}
                </div>
            </div>
            <button type="button" onClick={() => setActive((current) => (current - 1 + list.length) % list.length)} className="absolute left-4 top-1/2 z-10 -translate-y-1/2 rounded-full border border-zinc-800 bg-zinc-950/80 p-2 text-zinc-100 opacity-0 transition group-hover:opacity-100">‹</button>
            <button type="button" onClick={() => setActive((current) => (current + 1) % list.length)} className="absolute right-4 top-1/2 z-10 -translate-y-1/2 rounded-full border border-zinc-800 bg-zinc-950/80 p-2 text-zinc-100 opacity-0 transition group-hover:opacity-100">›</button>
            <div className="absolute bottom-4 left-1/2 z-10 flex -translate-x-1/2 gap-2">
                {list.map((item, index) => (
                    <button key={item.id || index} type="button" onClick={() => setActive(index)} className={`h-1.5 rounded-full ${index === active ? 'w-6 bg-zinc-100' : 'w-2 bg-zinc-600'}`} />
                ))}
            </div>
        </div>
    )
}

function Modal({ modals, size }) {
    const list = rows(modals)
    const [open, setOpen] = useState(list.length > 0)
    const [active, setActive] = useState(0)
    const { app } = usePage().props

    if (!open || !list.length) {
        return null
    }

    const modal = list[active]

    return (
        <div className="fixed inset-0 z-[999] flex items-center justify-center bg-black/80 p-4 backdrop-blur-sm">
            <div className="relative flex h-full w-full items-center justify-center overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900" style={{ maxWidth: size?.width || 800, maxHeight: size?.height || 800 }}>
                <button type="button" onClick={() => setOpen(false)} className="absolute right-4 top-4 z-10 rounded-full bg-zinc-950/50 p-2 text-white">✕</button>
                <img src={media(app.url, `platform/sliders/${modal.image}`)} alt="" className="h-full w-full object-cover opacity-60" />
                <div className="absolute inset-0 flex flex-col justify-end bg-gradient-to-t from-zinc-950 via-transparent p-8">
                    <div className="flex items-end justify-between gap-4">
                        <p className="max-w-md text-sm text-zinc-300">{modal.description}</p>
                        {modal.url ? <a href={modal.url} className="rounded bg-white px-4 py-2 text-xs font-semibold text-zinc-900">Saiba Mais</a> : null}
                    </div>
                </div>
            </div>
        </div>
    )
}

function ProfileLink({ type, name, children, className }) {
    return <Link href={route('profile.show', { type, name })} className={className}>{children}</Link>
}

function RankCard({ rank }) {
    const character = rank?.type === 'char'

    return (
        <article className="flex flex-col items-center justify-between rounded border border-zinc-900 bg-zinc-950 p-3.5 hover:border-zinc-800">
            <div className="relative mb-5 flex w-full justify-center">
                {character ? (
                    <div className="relative">
                        <img src={rank.avatar} alt="" className="h-16 w-16 object-contain" />
                        {rank.guild ? (
                            <ProfileLink type="guild" name={rank.guild} className="absolute -bottom-2.5 left-1/2 flex -translate-x-1/2 items-center gap-1.5 whitespace-nowrap rounded border border-zinc-800 bg-zinc-900 px-2 py-0.5 text-xs text-zinc-300">
                                <Mark svg={rank.mark} className="h-3.5 w-3.5" />
                                <span>{rank.guild}</span>
                            </ProfileLink>
                        ) : null}
                    </div>
                ) : (
                    <div className="flex flex-col items-center gap-1.5">
                        <Mark svg={rank.mark} className="h-16 w-16" />
                        <ProfileLink type="char" name={rank.master} className="flex items-center gap-1.5 rounded border border-zinc-800 bg-zinc-900 px-2 py-0.5 text-xs text-zinc-300">
                            <img src={rank.avatar} alt="" className="h-3.5 w-3.5 object-contain" />
                            <span>{rank.master}</span>
                        </ProfileLink>
                    </div>
                )}
            </div>
            <div className="w-full space-y-2 text-center">
                <h3 className="truncate text-xs font-semibold text-white">
                    <ProfileLink type={character ? 'char' : 'guild'} name={character ? rank.name : rank.guild} className="hover:text-blue-400">
                        {character ? rank.name : rank.guild}
                    </ProfileLink>
                </h3>
                <div className="flex items-center justify-center gap-1.5 rounded border border-zinc-800 bg-zinc-900/90 px-2.5 py-1">
                    <span className="text-xs font-semibold text-white">{rank.score}</span>
                    <span className="text-xs font-semibold uppercase tracking-wider text-blue-400">{rank.tag}</span>
                </div>
            </div>
        </article>
    )
}

function Rankings({ title, payload, style, limit }) {
    const [active, setActive] = useState(0)
    const groups = Array.isArray(payload) ? payload : []
    const box = payload && !Array.isArray(payload) ? rows(payload.rankings) : []

    return (
        <Section title={title}>
            <div className="p-4">
                {style === 'table' ? (
                    <div className="grid grid-cols-1 gap-3 sm:grid-cols-2">
                        {groups.map((group) => (
                            <article key={group.title} className="overflow-hidden rounded border border-zinc-900 bg-zinc-950">
                                <div className="flex items-center justify-between border-b border-zinc-800 bg-zinc-900/40 px-3.5 py-2.5">
                                    <h3 className="text-xs font-semibold uppercase tracking-wider text-white">{group.title}</h3>
                                    <span className="text-xs font-semibold uppercase tracking-wider text-blue-400">Top {limit}</span>
                                </div>
                                <div className="space-y-1.5 p-2">
                                    {rows(group.rankings).map((rank, index) => (
                                        <div key={`${rank.name || rank.guild}-${index}`} className="flex items-center justify-between gap-3 rounded border border-zinc-900 bg-zinc-900/90 px-2.5 py-2">
                                            <div className="flex min-w-0 items-center gap-2.5">
                                                <span className={`w-4 text-center text-xs font-semibold ${index === 0 ? 'text-blue-400' : 'text-zinc-500'}`}>{index + 1}</span>
                                                {rank.type === 'char' ? <img src={rank.avatar} alt="" className="h-7 w-7 object-contain" /> : <Mark svg={rank.mark} className="h-6 w-6" />}
                                                <ProfileLink type={rank.type === 'char' ? 'char' : 'guild'} name={rank.type === 'char' ? rank.name : rank.guild} className="truncate text-xs font-semibold text-zinc-200">
                                                    {rank.type === 'char' ? rank.name : rank.guild}
                                                </ProfileLink>
                                            </div>
                                            <div className="flex items-center gap-1.5 rounded border border-zinc-800 bg-zinc-950 px-2 py-1">
                                                <span className="text-xs font-semibold text-white">{rank.score}</span>
                                                <span className="text-xs font-semibold uppercase text-blue-400">{rank.tag}</span>
                                            </div>
                                        </div>
                                    ))}
                                </div>
                            </article>
                        ))}
                    </div>
                ) : style === 'compact' ? (
                    <div>
                        <div className="mb-4 flex flex-wrap gap-1.5 border-b border-zinc-900 pb-3">
                            {groups.map((group, index) => (
                                <button key={group.title} type="button" onClick={() => setActive(index)} className={`rounded border px-3 py-1.5 text-xs font-semibold uppercase ${active === index ? 'border-blue-500/10 bg-blue-950/30 text-white' : 'border-zinc-900 bg-zinc-950 text-zinc-500'}`}>
                                    {group.title}
                                </button>
                            ))}
                        </div>
                        <div className="grid grid-cols-1 gap-2 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4">
                            {rows(groups[active]?.rankings).map((rank, index) => <RankCard key={`${rank.name || rank.guild}-${index}`} rank={rank} />)}
                        </div>
                    </div>
                ) : (
                    <div className="grid grid-cols-1 gap-2 sm:grid-cols-2 lg:grid-cols-4">
                        {box.map((rank, index) => (
                            <div key={`${rank.title}-${index}`}>
                                <p className="mb-4 text-center text-xs font-semibold uppercase tracking-wider text-zinc-500">{rank.title}</p>
                                <RankCard rank={rank} />
                            </div>
                        ))}
                    </div>
                )}
            </div>
        </Section>
    )
}

function MarketHome({ items, coin, sections, labels }) {
    const list = rows(items)
    const { app } = usePage().props
    const [tip, setTip] = useState(null)

    if (!list.length) {
        return null
    }

    return (
        <Section title="Mercado de Itens" action={<Link href={route('plugins.market.item')} className="text-xs font-semibold uppercase tracking-wider text-zinc-500 hover:text-blue-400">Ver todos</Link>}>
            <div className="grid grid-cols-2 gap-2 p-3 sm:grid-cols-3 lg:grid-cols-4">
                {list.map((item) => {
                    const flags = itemFlags(item)
                    const name = itemName(item, labels)
                    const border = flags.fenrir ? 'border-orange-900/50' : flags.ancient ? 'border-yellow-900/50' : flags.excellent ? 'border-blue-900/50' : 'border-zinc-900'
                    const tone = flags.fenrir ? fenrirTone(flags.fenrirType) : flags.ancient ? 'text-yellow-500' : flags.excellent ? 'text-blue-400' : 'text-zinc-200'

                    return (
                        <article key={item.id} className={`flex flex-col justify-between rounded border bg-zinc-900/90 p-2.5 ${border}`}>
                            <div className="flex flex-col items-center">
                                <img
                                    src={itemImage(app.url, item.proto?.image)}
                                    alt={name}
                                    className="my-2 h-14 w-14 cursor-help object-contain"
                                    {...bindTip(setTip, item, name)}
                                />
                                <h3 className={`line-clamp-1 w-full text-center text-xs font-semibold ${tone}`}>{name}</h3>
                                <span className="mt-1.5 inline-block rounded border border-zinc-800 bg-zinc-950 px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wider text-zinc-400">
                                    {sections?.[item.proto?.section] || 'Outro'}
                                </span>
                            </div>
                            <div className="mt-2.5 border-t border-zinc-800 pt-2">
                                <Buy item={item} coin={coin} />
                            </div>
                        </article>
                    )
                })}
            </div>
            <ItemTip tip={tip} image={itemImage(app.url, tip?.item?.proto?.image)} />
        </Section>
    )
}

function Buy({ item, coin }) {
    const form = useForm({})
    const { auth } = usePage().props

    return (
        <button
            type="button"
            disabled={!auth?.user || form.processing}
            onClick={() => auth?.user && form.post(route('plugins.market.item.buy', { id: item.id }))}
            className="flex w-full items-center justify-center gap-1.5 rounded border border-zinc-800 bg-zinc-950 px-2 py-1"
        >
            <span className="text-xs font-semibold text-white">{money(item.price)}</span>
            <span className="text-xs font-semibold uppercase text-blue-400">{coin}</span>
        </button>
    )
}

function TopClass({ slots, classes, images }) {
    const [selected, setSelected] = useState(0)
    const { app } = usePage().props
    const character = slots?.[selected]
    const art = images?.arts?.[selected]

    return (
        <section className="border border-zinc-900 bg-zinc-950">
            <div className="border-b border-blue-950/80 bg-gradient-to-r from-blue-900/30 via-blue-900/20 to-transparent p-2">
                <h2 className="text-xs font-semibold uppercase tracking-wider text-white">Top Class</h2>
            </div>
            <div className="relative overflow-hidden bg-cover bg-center" style={{ backgroundImage: `url('${images?.background || ''}')` }}>
                <div
                    className="flex min-h-[260px] flex-col justify-between bg-gradient-to-t from-zinc-950 via-zinc-950/60 to-transparent p-4"
                    style={art ? { backgroundImage: `url('${art}')`, backgroundPosition: 'left bottom', backgroundRepeat: 'no-repeat' } : undefined}
                >
                    <div className="z-10 flex items-center justify-end gap-1.5">
                        {(images?.icons || []).map((icon, index) => (
                            <button key={icon} type="button" onClick={() => setSelected(index)} className={`h-11 w-11 border bg-zinc-950 p-0.5 ${selected === index ? 'border-blue-500 opacity-100 shadow-[0_0_8px_rgba(59,130,246,0.5)]' : 'border-zinc-800 opacity-60'}`}>
                                <img src={icon} alt="" className="h-full w-full object-cover" />
                            </button>
                        ))}
                    </div>
                    <div className="z-10 mt-6 flex justify-end">
                        <div className="w-full max-w-xs">
                            {character ? (
                                <div className="border border-zinc-800 bg-zinc-950/90 p-3 shadow-2xl backdrop-blur-sm">
                                    <div className="mb-2.5 flex items-center justify-between border-b border-zinc-900 pb-2">
                                        <span className="text-[10px] font-bold uppercase tracking-wider text-blue-400">{classes?.[character.Class]?.name}</span>
                                        <span className="text-xs font-bold text-white">{resets.format(Number(character.resets || 0))} <span className="text-[10px] font-medium uppercase text-zinc-500">RR</span></span>
                                    </div>
                                    <div className="flex items-center gap-3">
                                        <img src={portrait(app.url, character.Avatar)} alt="" className="h-12 w-12 border border-zinc-800 object-cover" />
                                        <div className="min-w-0 flex-1">
                                            <ProfileLink type="char" name={character.Name} className="block truncate text-sm font-bold text-white hover:text-blue-300">{character.Name}</ProfileLink>
                                            <span className="block text-[10px] font-medium uppercase tracking-wider text-zinc-500">Líder da Categoria</span>
                                        </div>
                                    </div>
                                </div>
                            ) : (
                                <div className="border border-zinc-900 bg-zinc-950/90 p-4 text-center">
                                    <p className="text-xs font-medium uppercase tracking-wider text-zinc-500">Sem registros para esta classe</p>
                                </div>
                            )}
                        </div>
                    </div>
                </div>
            </div>
        </section>
    )
}

export default function Home(props) {
    const { app } = usePage().props
    const posts = rows(props.posts)

    return (
        <div className="select-none space-y-2 font-sans">
            <Slider slides={props.sliders} />
            <Modal modals={props.modals} size={props.modal_size} />

            <Section
                title="Últimas Notícias"
                action={<Link href={route('posts.all')} className="text-xs font-semibold uppercase tracking-wider text-zinc-500 hover:text-blue-400">Ver todas</Link>}
            >
                <div className="space-y-1.5 p-2">
                    {posts.length ? posts.map((post) => (
                        <Link key={post.id || post.slug} href={route('posts.show', { post: post.slug })} className="group relative block bg-zinc-950 px-2 py-1 hover:bg-blue-900/10">
                            <div className="flex items-start justify-between gap-2">
                                <div className="flex-1 space-y-1">
                                    <div className="flex items-center gap-2">
                                        <span className="text-xs font-medium uppercase" style={{ color: `#${post.category?.color_tag || 'a1a1aa'}` }}>[{post.category?.name}]</span>
                                        <h3 className="text-xs font-medium text-white group-hover:text-blue-200">{post.title}</h3>
                                    </div>
                                    <p className="line-clamp-2 text-xs leading-relaxed text-zinc-400">{post.description}</p>
                                </div>
                                <span className="shrink-0 pt-0.5 text-xs font-semibold text-zinc-600">{when(post.created_at)}</span>
                            </div>
                        </Link>
                    )) : (
                        <div className="bg-zinc-900/30 p-6 text-center">
                            <p className="text-xs font-semibold uppercase tracking-wider text-zinc-500">Nenhuma notícia publicada ainda</p>
                        </div>
                    )}
                </div>
            </Section>

            {props.show_rankings ? <Rankings title="Rankings" payload={props.rankings} style={props.rankings_style} limit={props.rankings_limit} /> : null}
            {props.show_events ? <Rankings title="Rankings de Eventos" payload={props.event_rankings} style={props.event_style} limit={props.event_limit} /> : null}
            <MarketHome items={props.market_items} coin={props.market_coin} sections={props.item_sections} labels={props.fenrir_labels} />

            {props.show_castle ? (
                <section className="border border-zinc-900 bg-zinc-950">
                    <div className="border-b border-blue-950/80 bg-gradient-to-r from-blue-900/30 via-blue-900/20 to-transparent p-2">
                        <h2 className="text-xs font-semibold uppercase tracking-wider text-white">Castle Siege</h2>
                    </div>
                    <div className="p-4">
                        {props.castle ? (
                            <div className="flex flex-col items-center justify-between gap-4 border border-zinc-900 bg-zinc-900/30 p-4 sm:flex-row">
                                <div className="flex w-full items-center gap-4 sm:w-auto">
                                    <div className="shrink-0 border border-zinc-800 bg-zinc-950 p-2"><Mark svg={props.castle.mark} className="h-16 w-16" /></div>
                                    <div className="space-y-1">
                                        <span className="text-[10px] font-bold uppercase tracking-widest text-blue-400">Dono do Castelo</span>
                                        <div className="flex items-center gap-2">
                                            <img src={String(props.castle.avatar || '').startsWith('http') ? props.castle.avatar : portrait(app.url, props.castle.avatar)} alt="" className="h-5 w-5 border border-zinc-800 object-cover" />
                                            <ProfileLink type="guild" name={props.castle.OWNER_GUILD} className="text-base font-bold text-white hover:text-blue-300">{props.castle.OWNER_GUILD}</ProfileLink>
                                        </div>
                                        <div className="text-xs">
                                            <span className="text-zinc-500">Guild Master: </span>
                                            <ProfileLink type="char" name={props.castle.G_Master} className="font-semibold text-zinc-300 hover:text-white">{props.castle.G_Master}</ProfileLink>
                                        </div>
                                    </div>
                                </div>
                                <div className="w-full border-t border-zinc-900 pt-3 text-left sm:w-auto sm:border-l sm:border-t-0 sm:pl-4 sm:pt-0 sm:text-right">
                                    <span className="block text-[10px] font-bold uppercase tracking-widest text-zinc-500">Próxima Batalha</span>
                                    <span className="text-xs font-bold text-white">{props.castle_next}</span>
                                </div>
                            </div>
                        ) : (
                            <div className="border border-zinc-900 bg-zinc-900/30 p-6 text-center">
                                <p className="text-xs font-semibold uppercase tracking-wider text-zinc-500">O trono de Lorencia está vago</p>
                            </div>
                        )}
                    </div>
                </section>
            ) : null}

            {props.show_top_class ? <TopClass slots={props.top_class} classes={props.classes} images={props.top_class_images} /> : null}
        </div>
    )
}
