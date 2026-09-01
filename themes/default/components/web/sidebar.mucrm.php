<div class="w-[310px] space-y-6">
    <div class="grid grid-cols-5 gap-4">
        <a href="#" class="group relative flex items-center justify-center p-2 rounded-xl border border-zinc-800 bg-zinc-900/50 hover:bg-zinc-800 hover:border-zinc-700 transition-all duration-300">
            <img src="<?= e(src('images/redes/whatsapp.svg')) ?>" class="size-6 filter brightness-0 invert transition-all">
            <span class="absolute bottom-12 scale-0 opacity-0 group-hover:scale-100 group-hover:opacity-100 transition-all duration-200 rounded-lg bg-zinc-800 border border-zinc-700 px-3 py-1 text-xs text-white whitespace-nowrap shadow-xl">WhatsApp</span>
        </a>

        <a href="#" class="group relative flex items-center justify-center p-2 rounded-xl border border-zinc-800 bg-zinc-900/50 hover:bg-zinc-800 hover:border-zinc-700 transition-all duration-300">
            <img src="<?= e(src('images/redes/facebook.svg')) ?>" class="size-6 filter brightness-0 invert transition-all">
            <span class="absolute bottom-12 scale-0 opacity-0 group-hover:scale-100 group-hover:opacity-100 transition-all duration-200 rounded-lg bg-zinc-800 border border-zinc-700 px-3 py-1 text-xs text-white whitespace-nowrap shadow-xl">Facebook</span>
        </a>

        <a href="#" class="group relative flex items-center justify-center p-2 rounded-xl border border-zinc-800 bg-zinc-900/50 hover:bg-zinc-800 hover:border-zinc-700 transition-all duration-300">
            <img src="<?= e(src('images/redes/discord.svg')) ?>" class="size-6 filter brightness-0 invert transition-all">
            <span class="absolute bottom-12 scale-0 opacity-0 group-hover:scale-100 group-hover:opacity-100 transition-all duration-200 rounded-lg bg-zinc-800 border border-zinc-700 px-3 py-1 text-xs text-white whitespace-nowrap shadow-xl">Discord</span>
        </a>

        <a href="#" class="group relative flex items-center justify-center p-2 rounded-xl border border-zinc-800 bg-zinc-900/50 hover:bg-zinc-800 hover:border-zinc-700 transition-all duration-300">
            <img src="<?= e(src('images/redes/youtube.svg')) ?>" class="size-6 filter brightness-0 invert transition-all">
            <span class="absolute bottom-12 scale-0 opacity-0 group-hover:scale-100 group-hover:opacity-100 transition-all duration-200 rounded-lg bg-zinc-800 border border-zinc-700 px-3 py-1 text-xs text-white whitespace-nowrap shadow-xl">YouTube</span>
        </a>

        <a href="#" class="group relative flex items-center justify-center p-2 rounded-xl border border-zinc-800 bg-zinc-900/50 hover:bg-zinc-800 hover:border-zinc-700 transition-all duration-300">
            <img src="<?= e(src('images/redes/instagram.svg')) ?>" class="size-6 filter brightness-0 invert transition-all">
            <span class="absolute bottom-12 scale-0 opacity-0 group-hover:scale-100 group-hover:opacity-100 transition-all duration-200 rounded-lg bg-zinc-800 border border-zinc-700 px-3 py-1 text-xs text-white whitespace-nowrap shadow-xl">Instagram</span>
        </a>

        <a href="#" class="group relative flex items-center justify-center p-2 rounded-xl border border-zinc-800 bg-zinc-900/50 hover:bg-zinc-800 hover:border-zinc-700 transition-all duration-300">
            <img src="<?= e(src('images/redes/tik-tok.svg')) ?>" class="size-6 filter brightness-0 invert transition-all">
            <span class="absolute bottom-12 scale-0 opacity-0 group-hover:scale-100 group-hover:opacity-100 transition-all duration-200 rounded-lg bg-zinc-800 border border-zinc-700 px-3 py-1 text-xs text-white whitespace-nowrap shadow-xl">Tik Tok</span>
        </a>

        <a href="#" class="group relative flex items-center justify-center p-2 rounded-xl border border-zinc-800 bg-zinc-900/50 hover:bg-zinc-800 hover:border-zinc-700 transition-all duration-300">
            <img src="<?= e(src('images/redes/twitch.svg')) ?>" class="size-6 filter brightness-0 invert transition-all">
            <span class="absolute bottom-12 scale-0 opacity-0 group-hover:scale-100 group-hover:opacity-100 transition-all duration-200 rounded-lg bg-zinc-800 border border-zinc-700 px-3 py-1 text-xs text-white whitespace-nowrap shadow-xl">Twitch</span>
        </a>

        <a href="#" class="group relative flex items-center justify-center p-2 rounded-xl border border-zinc-800 bg-zinc-900/50 hover:bg-zinc-800 hover:border-zinc-700 transition-all duration-300">
            <img src="<?= e(src('images/redes/x.svg')) ?>" class="size-6 filter brightness-0 invert transition-all">
            <span class="absolute bottom-12 scale-0 opacity-0 group-hover:scale-100 group-hover:opacity-100 transition-all duration-200 rounded-lg bg-zinc-800 border border-zinc-700 px-3 py-1 text-xs text-white whitespace-nowrap shadow-xl">X</span>
        </a>
    </div>

    <div class="overflow-hidden border border-zinc-800 bg-zinc-950 shadow-2xl">
        <div class="bg-zinc-900/50 border-b border-zinc-800 p-4">
            <h3 class="text-zinc-100 font-semibold text-sm uppercase flex items-center gap-2">
                <i data-lucide="lock" class="w-4 h-4 text-zinc-500"></i>
                Painel de Controle
            </h3>
        </div>
        <?php if (logged()): ?>
        <div>
            <div class="p-5 space-y-3 border-b border-white/10">
                <div class="flex justify-between items-center text-sm">
                    <span class="text-zinc-400">Nome:</span>
                    <span class="text-zinc-100 font-semibold"><?= e(account()->memb_name) ?></span>
                </div>

                <div class="flex justify-between items-center text-sm">
                    <span class="text-zinc-400">Plano:</span>
                    <span
                        class="px-2 py-0.5 bg-amber-500/10 text-amber-500 rounded text-xs font-semibold ring-1 ring-amber-500/20">
                        <?= e(ucfirst(config('app.vip.types')[account()->accountPlan()])) ?>
                    </span>
                </div>

                <div class="flex justify-between items-center text-sm">
                    <span class="text-zinc-400">Expira em:</span>
                    <span class="text-zinc-100 font-semibold"><?= e(account()->AccountExpireDate->to_date_br()) ?></span>
                </div>

                <div class="pt-2 mt-2 border-t border-white/5 space-y-2">
                    <?php foreach(account()->getCoins() as $coin): ?>
                    <div class="flex justify-between items-center text-sm">
                        <span class="text-zinc-400"><?= e($coin['name']) ?>:</span>
                        <span class="text-zinc-400 font-semibold"><?= e($coin['value']) ?></span>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <nav class="p-2">
                <ul class="space-y-1">
                    <li>
                        <a href="<?= e(to('user.panel')) ?>"
                            class="flex items-center gap-3 px-3 py-2 text-sm text-zinc-300 hover:text-white hover:bg-white/5 rounded-lg transition-all group">
                            <i data-lucide="user" class="w-4 h-4 text-zinc-500 group-hover:text-zinc-400"></i>
                            <span class="font-semibold">Minha Conta</span>
                        </a>
                    </li>
                    <?php if(config('user.exchange.active')): ?>
                    <li>
                        <a href="<?= e(to('plugins.coin.index')) ?>"
                            class="flex items-center gap-3 px-3 py-2 text-sm text-zinc-300 hover:text-white hover:bg-white/5 rounded-lg transition-all group">
                            <i data-lucide="coins" class="w-4 h-4 text-zinc-500 group-hover:text-zinc-400"></i>
                            <span class="font-semibold">Troca de Moedas</span>
                        </a>
                    </li>
                    <?php endif; ?>
                    <?php if(config('app.plugins.market_character.active')): ?>
                    <li>
                        <a href="<?= e(to('plugins.market.character.index')) ?>"
                            class="flex items-center gap-3 px-3 py-2 text-sm text-zinc-300 hover:text-white hover:bg-white/5 rounded-lg transition-all group">
                            <i data-lucide="store" class="w-4 h-4 text-zinc-500 group-hover:text-zinc-400"></i>
                            <span class="font-semibold">Vender Personagem</span>
                        </a>
                    </li>
                    <?php endif; ?>
                    <?php if(config('app.plugins.market_items.active')): ?>
                    <li>
                        <a href="<?= e(to('plugins.market.item.index')) ?>"
                            class="flex items-center gap-3 px-3 py-2 text-sm text-zinc-300 hover:text-white hover:bg-white/5 rounded-lg transition-all group">
                            <i data-lucide="swords" class="w-4 h-4 text-zinc-500 group-hover:text-zinc-400"></i>
                            <span class="font-semibold">Mercado de Itens</span>
                        </a>
                    </li>
                    <?php endif; ?>
                    <?php if(config('app.plugins.recycle.active')): ?>
                    <li>
                        <a href="<?= e(to('plugins.recycle.index')) ?>"
                            class="flex items-center gap-3 px-3 py-2 text-sm text-zinc-300 hover:text-white hover:bg-white/5 rounded-lg transition-all group">
                            <i data-lucide="recycle" class="w-4 h-4 text-zinc-500 group-hover:text-zinc-400"></i>
                            <span class="font-semibold">Reciclar Itens</span>
                        </a>
                    </li>
                    <?php endif; ?>
                    <li>
                        <a href="<?= e(to('user.logout')) ?>"
                            class="flex items-center gap-3 px-3 py-2 text-sm text-red-400 hover:bg-red-400/10 rounded-lg transition-all group">
                            <i data-lucide="log-out" class="w-4 h-4 group-hover:scale-110 transition-transform"></i>
                            <span class="font-semibold">Sair da conta</span>
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
        <?php else: ?>
        <div class="p-5">
            <form action="<?= e(to('user.auth')) ?>" method="POST" class="space-y-4">
                <?= csrf() ?> <?= view('components.web.alert-message') ?>

                <div class="space-y-1.5">
                    <label for="username" class="text-[10px] font-bold uppercase tracking-wider text-zinc-500 ml-1">
                        Usuário
                    </label>
                    <div class="relative">
                        <i data-lucide="user"
                            class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-zinc-600"></i>
                        <input type="text" name="username" id="username" placeholder="Digite seu login"
                            autocomplete="off"
                            class="w-full pl-10 pr-4 py-2.5 rounded bg-zinc-900 border border-zinc-800 text-zinc-100 text-sm outline-none transition-all focus:border-zinc-600 focus:bg-zinc-900/80 placeholder:text-zinc-700" />
                    </div>
                    <?= view('components.web.input-error', ['name' => 'username']) ?>
                </div>

                <div class="space-y-1.5">
                    <label for="password" class="text-[10px] font-bold uppercase tracking-wider text-zinc-500 ml-1">
                        Senha
                    </label>
                    <div class="relative">
                        <i data-lucide="key-round"
                            class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-zinc-600"></i>
                        <input type="password" name="upassword" id="password" placeholder="********" autocomplete="off"
                            class="w-full pl-10 pr-4 py-2.5 rounded bg-zinc-900 border border-zinc-800 text-zinc-100 text-sm outline-none transition-all focus:border-zinc-600 focus:bg-zinc-900/80 placeholder:text-zinc-700" />
                    </div>
                    <?= view('components.web.input-error', ['name' => 'upassword']) ?>
                </div>

                <div class="pt-2"><?= view('components.web.button-submit', ['title'=> 'Entrar no Painel']) ?></div>

                <div class="flex justify-between items-center mt-4 pt-4 border-t border-zinc-900">
                    <a href="<?= e(to('register')) ?>"
                        class="text-[10px] text-zinc-600 hover:text-zinc-300 transition-colors uppercase font-bold">Cadastrar</a>
                    <a href="<?= e(to('recover.password')) ?>"
                        class="text-[10px] text-zinc-600 hover:text-zinc-300 transition-colors uppercase font-bold">Esqueci a senha</a>
                </div>
            </form>
        </div>
        <?php endif; ?>
    </div>

    <div class="overflow-hidden border border-zinc-800 bg-zinc-950 shadow-2xl">
        <div class="bg-zinc-900/50 border-b border-zinc-800 p-4">
            <h3 class="text-zinc-100 font-semibold text-sm uppercase flex items-center gap-2">
                <i data-lucide="info" class="w-4 h-4 text-zinc-500"></i>
                Informações do Servidor
            </h3>

            <div class="py-5 space-y-3">
                <div class="flex justify-between items-center text-sm">
                    <span class="text-zinc-400">Nome:</span>
                    <span class="text-zinc-100 font-semibold"><?= e(config('app.server.name')) ?></span>
                </div>

                <div class="flex justify-between items-center text-sm">
                    <span class="text-zinc-400">Versão:</span>
                    <span class="text-zinc-100 font-semibold"><?= e(config('app.server.version')) ?></span>
                </div>

                <div class="flex justify-between items-center text-sm">
                    <span class="text-zinc-400">Experiência:</span>
                    <span class="text-zinc-100 font-semibold"><?= e(config('app.server.experience')) ?>x</span>
                </div>

                <div class="flex justify-between items-center text-sm">
                    <span class="text-zinc-400">Drop:</span>
                    <span class="text-zinc-100 font-semibold"><?= e(config('app.server.bug_bless')) ?></span>
                </div>

                <div class="flex justify-between items-center text-sm">
                    <span class="text-zinc-400">Máx. Level:</span>
                    <span class="text-zinc-100 font-semibold"><?= e(config('app.server.max_level')) ?></span>
                </div>

                <div class="flex justify-between items-center text-sm">
                    <span class="text-zinc-400">Máx. Pontos:</span>
                    <span class="text-zinc-100 font-semibold"><?= e(config('app.server.max_points')) ?></span>
                </div>

                <div class="flex justify-between items-center text-sm">
                    <span class="text-zinc-400">Tipo de Reset:</span>
                    <span class="text-zinc-100 font-semibold"><?= e(config('app.server.type_reset')) ?></span>
                </div>

                <div class="pt-3 mt-3 border-t border-zinc-800/80 space-y-3">
                    <div class="text-zinc-400 text-xs font-semibold uppercase tracking-wider mb-1">
                        Jogadores Online
                    </div>

                    <?php foreach(get_accounts_online() as $server => $total): ?>
                    <div class="space-y-1">
                        <div class="flex justify-between items-center text-sm">
                            <span class="text-zinc-400"><?= e($server) ?></span>
                            <span class="text-zinc-100 font-semibold"><?= e($total) ?></span>
                        </div>

                        <div class="w-full bg-zinc-900 rounded-full h-1.5 overflow-hidden border border-zinc-800/60">
                            <div class="bg-gradient-to-r from-amber-500 to-emerald-500 h-full rounded-full transition-all duration-500 ease-out"
                                style="width: min(100%, calc((<?= e($total) ?> / 100) * 100%))"></div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>

    <div class="overflow-hidden border border-zinc-800 bg-zinc-950 shadow-2xl">
        <div class="bg-zinc-900/50 border-b border-zinc-800 p-4">
            <h3 class="text-zinc-100 font-semibold text-sm uppercase flex items-center gap-2">
                <i data-lucide="users" class="w-4 h-4 text-zinc-500"></i>
                Equipe do Servidor
            </h3>

            <div class="py-5 space-y-3">
                <?php $_i = get_staffs(); if (count($_i ?? []) > 0): foreach(get_staffs() as $staff): ?>
                <div class="flex justify-between items-center text-sm">
                    <span class="text-zinc-400"><?= e($staff['name']) ?>:</span>
                    <span class="font-semibold <?= e($staff['status'] == 'offline'? 'text-red-500':'text-green-500') ?>"><?= e(ucfirst($staff['status'])) ?></span>
                </div>
                <?php endforeach; else: ?>
                <div class="bg-yellow-500/10 border border-yellow-800 rounded-xl p-2">
                    <p class="text-center text-yellow-100 text-sm font-semibold flex items-center justify-center gap-2">
                        Não há membros
                    </p>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div x-data="eventTimers(<?= e(collect(config('events.daily'))) ?>, <?= e(collect(config('events.weekly'))) ?>)" x-init="start()" class="space-y-6">

        <div class="overflow-hidden border border-zinc-800 bg-zinc-950 shadow-2xl">
            <div class="bg-zinc-900/50 border-b border-zinc-800 p-4">
                <h3 class="text-zinc-100 font-semibold text-sm uppercase flex items-center gap-2">
                    <i data-lucide="clock" class="w-4 h-4 text-zinc-500"></i>
                    Eventos Diário
                </h3>
                <ul class="space-y-1 bg-zinc-900/50 rounded-lg p-2 border border-zinc-800">
                    <template x-for="event in dailyList" :key="event.name">
                        <li class="p-2 text-xs flex justify-between items-center rounded transition-colors duration-300"
                            :class="event.diff <= 60 ? 'bg-emerald-500 text-white font-medium animate-pulse' : 'text-zinc-300 hover:bg-zinc-800/40'">
                            <span x-text="event.name"></span>
                            <span class="font-semibold font-mono" x-text="event.countdown"></span>
                        </li>
                    </template>
                </ul>
            </div>
        </div>

        <div class="overflow-hidden border border-zinc-800 bg-zinc-950 shadow-2xl">
            <div class="bg-zinc-900/50 border-b border-zinc-800 p-4">
                <h3 class="text-zinc-100 font-semibold text-sm uppercase flex items-center gap-2">
                    <i data-lucide="calendar" class="w-4 h-4 text-zinc-500"></i>
                    Eventos Semanal
                </h3>
                <ul class="space-y-1 bg-zinc-900/50 rounded-lg p-2 border border-zinc-800">
                    <template x-for="event in weeklyList" :key="event.name">
                        <li class="p-2 text-xs flex justify-between items-center rounded transition-colors duration-300"
                            :class="event.diff <= 60 ? 'bg-emerald-500 text-white font-medium animate-pulse' : 'text-zinc-300 hover:bg-zinc-800/40'">
                            <div>
                                <span x-text="event.name"></span>
                                <span class="text-[10px] text-zinc-500 block" :class="event.diff <= 60 ? 'text-emerald-200' : ''" x-text="`(${event.dayName})`"></span>
                            </div>
                            <span class="font-semibold font-mono" x-text="event.countdown"></span>
                        </li>
                    </template>
                </ul>
            </div>
        </div>

    </div>
</div>