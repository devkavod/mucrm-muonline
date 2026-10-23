import { Link, useForm, usePage } from '@inertiajs/react'
import { src, theme_src } from '@mucrm/asset'
import Flash from '../components/Flash'
import { loginSchema } from '../lib/schemas'
import { rejectInvalid } from '../lib/validate'
import { useEventClock } from './events'

const navIdle = 'flex items-center rounded-md border border-transparent p-2 text-xs font-semibold uppercase tracking-wider text-zinc-400 transition-colors hover:bg-zinc-900 hover:text-white'
const navOn = 'flex items-center rounded-md border border-blue-500/30 bg-blue-950/40 p-2 text-xs font-semibold uppercase tracking-wider text-blue-400'

function pathname(value) {
    if (typeof value !== 'string' || value === '') {
        return ''
    }

    try {
        const path = value.startsWith('http') ? new URL(value).pathname : value.split('?')[0]

        return path.length > 1 ? path.replace(/\/$/, '') : path || '/'
    } catch {
        return ''
    }
}

function Card({ title, children }) {
    return (
        <section className="overflow-hidden rounded border border-zinc-900 bg-zinc-950">
            <div className="border-b border-blue-950/80 bg-gradient-to-r from-blue-900/30 via-blue-900/20 to-transparent p-2">
                <h2 className="text-xs font-semibold uppercase tracking-wider text-white">{title}</h2>
            </div>
            {children}
        </section>
    )
}

function Row({ label, value, valueClass = 'text-white font-medium' }) {
    return (
        <div className="flex items-center justify-between rounded bg-zinc-900/60 p-2 text-xs">
            <span className="text-zinc-400">{label}</span>
            <span className={valueClass}>{value}</span>
        </div>
    )
}

function Navigation({ menu }) {
    const current = pathname(usePage().url)

    return (
        <nav className="mb-3 w-full select-none border border-zinc-900 bg-zinc-950 p-1 font-sans">
            <ul className="flex flex-wrap items-center gap-1">
                {(menu || []).map((item) => {
                    const href = route(item.route)
                    const on = pathname(href) === current

                    return (
                        <li key={item.route}>
                            <Link href={href} className={on ? navOn : navIdle}>{item.label}</Link>
                        </li>
                    )
                })}
            </ul>
        </nav>
    )
}

function SidebarLeft({ server, online, staff }) {
    return (
        <aside className="flex w-full shrink-0 select-none flex-col gap-2 font-sans lg:w-[260px]">
            <Card title="Servidor">
                <div className="space-y-1.5 p-2">
                    <Row label="Nome:" value={server?.name} />
                    <Row label="Versão:" value={server?.version} />
                    <Row label="Experiência:" value={server?.experience} />
                    <Row label="Drop:" value={server?.drop} />
                    <Row label="Máx. Level:" value={server?.max_level} />
                    <Row label="Máx. Pontos:" value={server?.max_points} />
                    <Row label="Tipo de Reset:" value={server?.type_reset} />

                    <div className="space-y-1.5 px-1 pt-4">
                        <span className="block px-1 text-xs font-semibold uppercase tracking-wider text-zinc-400">Status Online</span>
                        {(online || []).map((row) => (
                            <div key={row.name} className="space-y-1 px-1">
                                <div className="flex items-center justify-between text-xs">
                                    <span className="text-zinc-300">{row.name}</span>
                                    <span className="font-semibold text-white">{row.total}</span>
                                </div>
                                <div className="h-1.5 overflow-hidden rounded-full bg-zinc-900">
                                    <div className="h-full rounded-full bg-blue-600" style={{ width: `${Math.min(100, Number(row.total) || 0)}%` }} />
                                </div>
                            </div>
                        ))}
                        <div className="flex justify-end">
                            <Link href={route('players.online')} className="text-xs text-blue-400">Ver todos</Link>
                        </div>
                    </div>
                </div>
            </Card>

            <Card title="Equipe">
                <div className="p-2">
                    {staff?.length ? (
                        <div className="space-y-1.5">
                            {staff.map((member) => {
                                const offline = String(member.status).toLowerCase() === 'offline'

                                return (
                                    <Row
                                        key={member.name}
                                        label={`${member.name}:`}
                                        value={member.status ? member.status.charAt(0).toUpperCase() + member.status.slice(1) : ''}
                                        valueClass={offline ? 'font-medium text-red-500' : 'font-medium text-emerald-400'}
                                    />
                                )
                            })}
                        </div>
                    ) : (
                        <div className="rounded bg-zinc-900/50 p-2 text-center">
                            <p className="text-xs font-medium text-zinc-400">Nenhum membro ativo</p>
                        </div>
                    )}
                </div>
            </Card>
        </aside>
    )
}

function LoginForm() {
    const form = useForm({ username: '', upassword: '' })
    const pageErrors = usePage().props.errors

    function submit(event) {
        event.preventDefault()

        if (rejectInvalid(form, loginSchema)) {
            return
        }

        form.post(route('user.auth'))
    }

    const usernameError = form.errors.username || pageErrors?.username
    const passwordError = form.errors.upassword || pageErrors?.upassword

    return (
        <form onSubmit={submit} className="space-y-3 p-3">
            <label className="block space-y-1">
                <span className="text-xs font-semibold uppercase tracking-wider text-zinc-400">Login</span>
                <input
                    name="username"
                    autoComplete="username"
                    placeholder="Digite seu login"
                    value={form.data.username}
                    onChange={(event) => form.setData('username', event.target.value)}
                    className="w-full rounded border border-zinc-800 bg-zinc-900/90 px-3 py-2 text-xs text-white outline-none placeholder:text-zinc-600 focus:border-blue-500/70"
                />
                {usernameError ? <span className="block text-[11px] text-rose-400">{usernameError}</span> : null}
            </label>

            <label className="block space-y-1">
                <span className="text-xs font-semibold uppercase tracking-wider text-zinc-400">Senha</span>
                <input
                    name="upassword"
                    type="password"
                    autoComplete="current-password"
                    placeholder="••••••••"
                    value={form.data.upassword}
                    onChange={(event) => form.setData('upassword', event.target.value)}
                    className="w-full rounded border border-zinc-800 bg-zinc-900/90 px-3 py-2 text-xs text-white outline-none placeholder:text-zinc-600 focus:border-blue-500/70"
                />
                {passwordError ? <span className="block text-[11px] text-rose-400">{passwordError}</span> : null}
            </label>

            <div className="flex items-center justify-between border-t border-zinc-900 pt-2">
                <button type="submit" disabled={form.processing}>Entrar</button>
                <div className="flex flex-col gap-0.5 text-right">
                    <Link href={route('register')} className="text-[10px] font-semibold uppercase tracking-wider text-zinc-400 hover:text-blue-400">Cadastrar</Link>
                    <Link href={route('recover.password')} className="text-[10px] font-semibold uppercase tracking-wider text-zinc-400 hover:text-blue-400">Esqueci senha</Link>
                </div>
            </div>
        </form>
    )
}

function AccountPanel({ account }) {
    return (
        <div className="space-y-1.5 p-1">
            <Row label="Nome:" value={account.name} />
            <Row label="Plano:" value={account.plan} valueClass="text-xs font-semibold uppercase text-blue-400" />
            <Row label="Expira em:" value={account.expires} />
            {account.coins?.length ? (
                <div className="space-y-1.5 border-t border-zinc-900 pt-1.5">
                    {account.coins.map((coin) => (
                        <Row key={coin.name} label={`${coin.name}:`} value={coin.value} />
                    ))}
                </div>
            ) : null}
            <nav className="space-y-0.5 pt-1">
                {(account.links || []).map((item) => {
                    const leave = item.route === 'user.logout'

                    return (
                        <Link
                            key={item.route}
                            href={route(item.route)}
                            className={leave
                                ? 'flex items-center justify-between rounded px-2 py-1.5 text-zinc-500 transition-colors hover:bg-red-950/20 hover:text-red-400'
                                : 'flex items-center justify-between rounded px-2 py-1.5 text-zinc-400 transition-colors hover:bg-zinc-900 hover:text-white'}
                        >
                            <span className="text-xs font-semibold uppercase tracking-wider">{item.label}</span>
                            <span className="text-xs font-semibold text-zinc-600">›</span>
                        </Link>
                    )
                })}
            </nav>
        </div>
    )
}

function EventRow({ name, extra, countdown, soon }) {
    return (
        <div className={`flex items-center justify-between rounded bg-zinc-900/60 p-2 text-xs ${soon ? 'text-white' : 'text-zinc-300'}`}>
            <div className="flex flex-col">
                <span className="text-xs font-medium uppercase tracking-wide">{name}</span>
                {extra ? <span className={`text-xs ${soon ? 'text-blue-300' : 'text-zinc-400'}`}>{extra}</span> : null}
            </div>
            <span className={`text-xs font-semibold ${soon ? 'text-blue-400' : 'text-white'}`}>{countdown}</span>
        </div>
    )
}

function Events({ events }) {
    const { dailyList, weeklyList } = useEventClock(events?.daily, events?.weekly)

    return (
        <div className="flex flex-col gap-2">
            <Card title="Eventos Diários">
                <div className="space-y-1.5 p-2">
                    {dailyList.map((event) => (
                        <EventRow key={event.name} name={event.name} countdown={event.countdown} soon={event.diff <= 60} />
                    ))}
                </div>
            </Card>
            <Card title="Eventos Semanais">
                <div className="space-y-1.5 p-2">
                    {weeklyList.map((event) => (
                        <EventRow key={event.name} name={event.name} extra={event.dayName} countdown={event.countdown} soon={event.diff <= 60} />
                    ))}
                </div>
            </Card>
        </div>
    )
}

function SidebarRight({ account, events }) {
    return (
        <div className="flex w-full shrink-0 select-none flex-col gap-2 rounded bg-zinc-900/90 p-0.5 font-sans lg:w-[260px]">
            <Card title="Painel de Controle">
                {account ? <AccountPanel account={account} /> : <LoginForm />}
            </Card>
            <Events events={events} />
        </div>
    )
}

export default function Shell({ children }) {
    const { app, shell } = usePage().props
    const banner = theme_src('images/banner.jpg')
    const logo = src('images/logo.png')
    const name = shell?.server?.name || app?.name || 'MUCRM'

    return (
        <div className="min-h-screen bg-[#1A1A1E] font-sans text-zinc-300 antialiased">
            <Flash />

            <header
                className="pointer-events-none relative mx-auto flex h-[300px] max-w-[1100px] items-center justify-end bg-cover bg-center px-8"
                style={{ backgroundImage: banner ? `url('${banner}')` : undefined, backgroundSize: '100% auto' }}
            >
                {logo ? (
                    <img src={logo} alt={name} title={name} className="pointer-events-auto h-48 drop-shadow-[0_20px_50px_rgba(0,0,0,1)]" />
                ) : null}
            </header>

            <main className="relative mx-auto mb-20 max-w-[1100px]">
                <Navigation menu={shell?.menu} />
                <div className="relative flex flex-col items-start justify-between gap-1 lg:flex-row">
                    <SidebarLeft server={shell?.server} online={shell?.online} staff={shell?.staff} />
                    <div className="w-full flex-1 space-y-6">{children}</div>
                    <SidebarRight account={shell?.account} events={shell?.events} />
                </div>
            </main>

            <footer className="border-t border-zinc-800 bg-zinc-950/90 py-10 backdrop-blur-md">
                <div className="mx-auto flex max-w-[1070px] flex-col items-center justify-between gap-4 px-4 md:flex-row">
                    <div className="text-center md:text-left">
                        <p className="text-lg font-bold uppercase tracking-tight text-zinc-100">{name}</p>
                        <p className="mt-1 text-xs text-zinc-500">© Copyright {shell?.year} | Todos os direitos reservados.</p>
                    </div>
                    <div className="flex flex-col items-center md:items-end">
                        <span className="rounded bg-zinc-800 px-2 py-1 font-mono text-[10px] tracking-tighter text-zinc-400">ENGINE: MUCRM WEB 4.0</span>
                        <p className="mt-2 text-[10px] uppercase tracking-widest text-zinc-600">Powered by MUCRM Game Framework</p>
                    </div>
                </div>
            </footer>
        </div>
    )
}
