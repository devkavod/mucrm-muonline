<div class="w-[260px] flex flex-col p-0.5 rounded bg-zinc-900/90 gap-2 font-sans select-none">
    <div class=" rounded border border-zinc-900 bg-zinc-950 overflow-hidden">
        <div class="p-2 border-b border-blue-950/80 bg-gradient-to-r from-blue-900/30 via-blue-900/20 to-transparent flex items-center justify-between">
            <h3 class="text-white font-semibold text-xs uppercase tracking-wider">Painel de Controle</h3>
        </div>

        <?php if (logged()): ?>
            <div class="p-1 space-y-1.5">
                <div class="flex px-2 py-1.5 rounded bg-zinc-900/90 justify-between items-center text-xs">
                    <span class="text-zinc-400">Nome:</span>
                    <span class="text-white font-medium"><?= e(account()->memb_name) ?></span>
                </div>

                <div class="flex px-2 py-1.5 rounded bg-zinc-900/90 justify-between items-center text-xs">
                    <span class="text-zinc-400">Plano:</span>
                    <span class="text-blue-400 font-semibold uppercase text-xs">
                        <?= e(config('app.vip.types')[account()->account_plan()]) ?>
                    </span>
                </div>

                <div class="flex px-2 py-1.5 rounded bg-zinc-900/90 justify-between items-center text-xs">
                    <span class="text-zinc-400">Expira em:</span>
                    <span class="text-white font-medium text-xs"><?= e(account()->AccountExpireDate->to_date_br()) ?></span>
                </div>

                <div class="pt-1.5 space-y-1.5 border-t border-zinc-900">
                    <?php foreach (account()->get_coins() as $coin): ?>
                        <div class="flex px-2 py-1.5 rounded bg-zinc-900/90 justify-between items-center text-xs">
                            <span class="text-zinc-400"><?= e($coin['name']) ?>:</span>
                            <span class="text-white font-medium"><?= e($coin['value']) ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>

                <nav class="pt-1 space-y-0.5">
                    <a href="<?= e(to('user.panel')) ?>"
                        class="flex items-center justify-between px-2 py-1.5 rounded text-zinc-400 hover:text-white hover:bg-zinc-900 transition-colors">
                        <span class="text-xs font-semibold uppercase tracking-wider">Minha Conta</span>
                        <span class="text-zinc-600 text-xs font-semibold">&rsaquo;</span>
                    </a>
                    <?php if (config('user.exchange.active')): ?>
                        <a href="<?= e(to('plugins.coin.index')) ?>"
                            class="flex items-center justify-between px-2 py-1.5 rounded text-zinc-400 hover:text-white hover:bg-zinc-900 transition-colors">
                            <span class="text-xs font-semibold uppercase tracking-wider">Troca de Moedas</span>
                            <span class="text-zinc-600 text-xs font-semibold">&rsaquo;</span>
                        </a>
                    <?php endif; ?>
                    <?php if (config('app.plugins.market_character.active')): ?>
                        <a href="<?= e(to('plugins.market.character.index')) ?>"
                            class="flex items-center justify-between px-2 py-1.5 rounded text-zinc-400 hover:text-white hover:bg-zinc-900 transition-colors">
                            <span class="text-xs font-semibold uppercase tracking-wider">Vender Personagem</span>
                            <span class="text-zinc-600 text-xs font-semibold">&rsaquo;</span>
                        </a>
                    <?php endif; ?>
                    <?php if (config('app.plugins.market_items.active')): ?>
                        <a href="<?= e(to('plugins.market.item.index')) ?>"
                            class="flex items-center justify-between px-2 py-1.5 rounded text-zinc-400 hover:text-white hover:bg-zinc-900 transition-colors">
                            <span class="text-xs font-semibold uppercase tracking-wider">Mercado de Itens</span>
                            <span class="text-zinc-600 text-xs font-semibold">&rsaquo;</span>
                        </a>
                    <?php endif; ?>
                    <?php if (config('app.plugins.recycle.active')): ?>
                        <a href="<?= e(to('plugins.recycle.index')) ?>"
                            class="flex items-center justify-between px-2 py-1.5 rounded text-zinc-400 hover:text-white hover:bg-zinc-900 transition-colors">
                            <span class="text-xs font-semibold uppercase tracking-wider">Reciclar Itens</span>
                            <span class="text-zinc-600 text-xs font-semibold">&rsaquo;</span>
                        </a>
                    <?php endif; ?>
                    <?php if (config('app.plugins.workshop.active') ?? false): ?>
                        <a href="<?= e(to('plugins.workshop.index')) ?>"
                            class="flex items-center justify-between px-2 py-1.5 rounded text-zinc-400 hover:text-white hover:bg-zinc-900 transition-colors">
                            <span class="text-xs font-semibold uppercase tracking-wider">Oficina</span>
                            <span class="text-zinc-600 text-xs font-semibold">&rsaquo;</span>
                        </a>
                    <?php endif; ?>
                    <?php if (config('app.plugins.auction.active')): ?>
                        <a href="<?= e(to('plugins.auction')) ?>"
                            class="flex items-center justify-between px-2 py-1.5 rounded text-zinc-400 hover:text-white hover:bg-zinc-900 transition-colors">
                            <span class="text-xs font-semibold uppercase tracking-wider">Leilões</span>
                            <span class="text-zinc-600 text-xs font-semibold">&rsaquo;</span>
                        </a>
                    <?php endif; ?>
                    <a href="<?= e(to('plugins.raffles')) ?>"
                        class="flex items-center justify-between px-2 py-1.5 rounded text-zinc-400 hover:text-white hover:bg-zinc-900 transition-colors">
                        <span class="text-xs font-semibold uppercase tracking-wider">Sorteios</span>
                        <span class="text-zinc-600 text-xs font-semibold">&rsaquo;</span>
                    </a>
                    <a href="<?= e(to('plugins.prizes')) ?>"
                        class="flex items-center justify-between px-2 py-1.5 rounded text-zinc-400 hover:text-white hover:bg-zinc-900 transition-colors">
                        <span class="text-xs font-semibold uppercase tracking-wider">Meus Prêmios</span>
                        <span class="text-zinc-600 text-xs font-semibold">&rsaquo;</span>
                    </a>
                    <a href="<?= e(to('user.logout')) ?>"
                        class="flex items-center justify-between px-2 py-1.5 rounded text-zinc-500 hover:text-red-400 hover:bg-red-950/20 transition-colors">
                        <span class="text-xs font-semibold uppercase tracking-wider">Sair da Conta</span>
                        <span class="text-zinc-600 text-xs font-semibold">&rsaquo;</span>
                    </a>
                </nav>
            </div>
        <?php else: ?>
            <div class="p-3">
                <form action="<?= e(to('user.auth')) ?>" method="POST" class="space-y-3">
                    <?= csrf() ?>
                    <?= view('_components.web.alert-message') ?>

                    <div class="space-y-1">
                        <label for="username" class="text-xs font-semibold uppercase tracking-wider text-zinc-400">
                            Login
                        </label>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-zinc-500 group-focus-within:text-blue-400 transition-colors">
                                <i data-lucide="user" class="w-4 h-4"></i>
                            </div>
                            <input type="text" name="username" id="username" placeholder="Digite seu login"
                                autocomplete="off"
                                class="w-full pl-8 pr-3 py-2 rounded bg-zinc-900/90 border border-zinc-800 text-white text-xs outline-none transition-colors focus:border-blue-500/70 focus:bg-zinc-900 placeholder:text-zinc-600" />
                        </div>
                        <?= view('_components.web.input-error', ['name' => 'username']) ?>
                    </div>

                    <div class="space-y-1">
                        <label for="password" class="text-xs font-semibold uppercase tracking-wider text-zinc-400">
                            Senha
                        </label>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-zinc-500 group-focus-within:text-blue-400 transition-colors">
                                <i data-lucide="key" class="w-4 h-4"></i>
                            </div>
                            <input type="password" name="upassword" id="password" placeholder="••••••••" autocomplete="off"
                                class="w-full pl-8 pr-3 py-2 rounded bg-zinc-900/90 border border-zinc-800 text-white text-xs outline-none transition-colors focus:border-blue-500/70 focus:bg-zinc-900 placeholder:text-zinc-600" />
                        </div>
                        <?= view('_components.web.input-error', ['name' => 'upassword']) ?>
                    </div>

                    <div class="flex justify-between items-center pt-2 border-t border-zinc-900">
                        <?= view('_components.web.button-submit', ['title' => 'Entrar']) ?>
                        <div class="flex flex-col gap-0.5 text-right">
                            <a href="<?= e(to('register')) ?>"
                                class="text-[10px] text-zinc-400 hover:text-blue-400 transition-colors uppercase font-semibold tracking-wider">Cadastrar</a>
                            <a href="<?= e(to('recover.password')) ?>"
                                class="text-[10px] text-zinc-400 hover:text-blue-400 transition-colors uppercase font-semibold tracking-wider">Esqueci senha</a>
                        </div>
                    </div>
                </form>
            </div>
        <?php endif; ?>
    </div>

    <div x-data="eventTimers(<?= e(collect(config('events.daily'))) ?>, <?= e(collect(config('events.weekly'))) ?>)" x-init="start()" class="flex flex-col gap-2">
        <div class=" rounded border border-zinc-900 bg-zinc-950 overflow-hidden">
            <div class="p-2 border-b border-blue-950/80 bg-gradient-to-r from-blue-900/30 via-blue-900/20 to-transparent flex items-center justify-between">
                <h3 class="text-white font-semibold text-xs uppercase tracking-wider">Eventos Diários</h3>
            </div>

            <div class="p-2 space-y-1.5">
                <template x-for="event in dailyList" :key="event.name">
                    <div class="flex p-2 rounded bg-zinc-900/60 justify-between items-center text-xs transition-colors"
                        :class="event.diff <= 60 ? 'text-white' : 'text-zinc-300'">
                        <span x-text="event.name" class="uppercase text-xs font-medium tracking-wide"></span>
                        <span class="text-xs font-semibold" :class="event.diff <= 60 ? 'text-blue-400' : 'text-white'" x-text="event.countdown"></span>
                    </div>
                </template>
            </div>
        </div>

        <div class=" rounded border border-zinc-900 bg-zinc-950 overflow-hidden">
            <div class="p-2 border-b border-blue-950/80 bg-gradient-to-r from-blue-900/30 via-blue-900/20 to-transparent flex items-center justify-between">
                <h3 class="text-white font-semibold text-xs uppercase tracking-wider">Eventos Semanais</h3>
            </div>

            <div class="p-2 space-y-1.5">
                <template x-for="event in weeklyList" :key="event.name">
                    <div class="flex p-2 rounded bg-zinc-900/60 justify-between items-center text-xs transition-colors"
                        :class="event.diff <= 60 ? 'text-white' : 'text-zinc-300'">
                        <div class="flex flex-col">
                            <span x-text="event.name" class="uppercase text-xs font-medium tracking-wide"></span>
                            <span class="text-xs text-zinc-400" :class="event.diff <= 60 ? 'text-blue-300' : ''" x-text="`${event.dayName}`"></span>
                        </div>
                        <span class="text-xs font-semibold" :class="event.diff <= 60 ? 'text-blue-400' : 'text-white'" x-text="event.countdown"></span>
                    </div>
                </template>
            </div>
        </div>
    </div>
</div>