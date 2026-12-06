<aside x-data="{ openSettings: false }" :class="sidebar ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
    class="fixed inset-y-0 left-0 z-50 flex w-64 flex-col border-r border-[#222222] bg-black transition-transform duration-300 ease-in-out">

    <div class="flex h-16 shrink-0 items-center justify-between gap-3 border-b border-[#222222] px-4">

        <div class="flex min-w-0 items-center gap-2.5">

            <div class="flexitems-center justify-center rounded-md border border-[#222222] bg-[#111111]">

                <span class="text-[10px] font-semibold tracking-tight text-[#FAFAFA]">
                    <img src="<?= e(asset('images/logo.png')) ?>" alt="MUCRM" class="grayscale">
                </span>

            </div>
        </div>

        <button type="button" @click="sidebar = false"
            class="flex size-8 shrink-0 items-center justify-center rounded-md text-[#A1A1A1] transition-colors hover:bg-[#171717] hover:text-[#FAFAFA] lg:hidden">

            <i data-lucide="x" class="size-4"></i>

        </button>

    </div>

    <div class="shrink-0 border-b border-[#222222] px-3 py-3">

        <form action="<?= e(to('admin.accounts')) ?>" method="GET" class="w-full">

            <label for="admin-account-search" class="mb-2 block px-1 text-xs font-medium text-[#737373]">

                Busca rápida

            </label>

            <div class="relative">

                <input id="admin-account-search" type="text" name="search" placeholder="Buscar conta..."
                    class="h-9 w-full rounded-md border border-[#222222] bg-[#0A0A0A] pl-3 pr-9 text-sm text-[#FAFAFA] outline-none transition-colors placeholder:text-[#737373] hover:border-[#333333] focus:border-[#3B82F6]" />

                <button type="submit" aria-label="Buscar conta"
                    class="absolute right-1 top-1 flex size-7 cursor-pointer items-center justify-center rounded-md text-[#737373] transition-colors hover:text-[#FAFAFA]">

                    <i data-lucide="arrow-right" class="size-3.5"></i>

                </button>

            </div>

        </form>

    </div>

    <nav class="custom-scrollbar min-h-0 flex-1 space-y-4 overflow-y-auto px-3 py-4">

        <div>

            <p class="mb-2 px-2.5 text-[11px] font-medium uppercase tracking-wider text-[#737373]">
                Principal
            </p>

            <div class="space-y-0.5">

                <?= view('panels.admin._components.link', [
                    'route' => 'admin.dashboard',
                    'label' => 'Dashboard',
                    'icon' => 'layout-dashboard'
                ]) ?>

                <?= view('panels.admin._components.link', [
                    'route' => 'admin.players.online',
                    'label' => 'Jogadores Online',
                    'icon' => 'users'
                ]) ?>

                <div>

                    <button type="button" @click="openSettings = !openSettings" :aria-expanded="openSettings" :class="openSettings
                            ? 'bg-[#171717] text-[#FAFAFA]'
                            : 'text-[#A1A1A1] hover:bg-[#111111] hover:text-[#FAFAFA]'"
                        class="flex min-h-9 w-full cursor-pointer items-center justify-between gap-3 rounded-md px-2.5 py-2 text-left text-sm font-medium transition-colors">

                        <span class="flex min-w-0 items-center gap-2.5">

                            <i data-lucide="settings" class="size-4 shrink-0"></i>

                            <span>
                                Configurações
                            </span>

                        </span>

                        <i data-lucide="chevron-down" :class="openSettings ? 'rotate-180' : ''"
                            class="size-4 shrink-0 text-[#737373] transition-transform duration-200">
                        </i>

                    </button>

                    <ul x-show="openSettings" x-collapse x-cloak
                        class="ml-4 mt-1 space-y-0.5 overflow-hidden border-l border-[#222222] pl-2">

                        <?= view('panels.admin._components.link', [
                            'route' => 'admin.config.website',
                            'label' => 'Configurações do Site',
                            'icon' => 'globe'
                        ]) ?>

                        <?= view('panels.admin._components.link', [
                            'route' => 'admin.config.character',
                            'label' => 'Personagens',
                            'icon' => 'swords'
                        ]) ?>

                        <?= view('panels.admin._components.link', [
                            'route' => 'admin.config.maps',
                            'label' => 'Mapas',
                            'icon' => 'map'
                        ]) ?>

                        <?= view('panels.admin._components.link', [
                            'route' => 'admin.config.ranking',
                            'label' => 'Rankings',
                            'icon' => 'trophy'
                        ]) ?>

                        <?= view('panels.admin._components.link', [
                            'route' => 'admin.config.user',
                            'label' => 'Usuário',
                            'icon' => 'users'
                        ]) ?>

                        <?= view('panels.admin._components.link', [
                            'route' => 'admin.config.plugin',
                            'label' => 'Plugin',
                            'icon' => 'plug'
                        ]) ?>

                        <?= view('panels.admin._components.link', [
                            'route' => 'admin.config.gate',
                            'label' => 'Redes Sociais',
                            'icon' => 'globe'
                        ]) ?>

                        <?= view('panels.admin._components.link', [
                            'route' => 'admin.config.events',
                            'label' => 'Eventos Automático',
                            'icon' => 'calendar-days'
                        ]) ?>

                    </ul>

                </div>

                <?= view('panels.admin._components.link', [
                    'route' => 'admin.posts',
                    'label' => 'Notícias',
                    'icon' => 'newspaper'
                ]) ?>

                <?= view('panels.admin._components.link', [
                    'route' => 'admin.guide',
                    'label' => 'Guia do Jogo',
                    'icon' => 'book-open'
                ]) ?>

                <?= view('panels.admin._components.link', [
                    'route' => 'admin.forum',
                    'label' => 'Fórum',
                    'icon' => 'messages-square'
                ]) ?>

                <?= view('panels.admin._components.link', [
                    'route' => 'admin.tickets.index',
                    'label' => 'Suporte',
                    'icon' => 'headset'
                ]) ?>

                <?php if (config('app.plugins.finance.active') ?? config('app.plugins.finance')): ?>
                    <?= view('panels.admin._components.link', [
                        'route' => 'admin.finance',
                        'label' => 'Painel Financeiro',
                        'icon' => 'wallet'
                    ]) ?>
                <?php endif; ?>

                <?= view('panels.admin._components.link', [
                    'route' => 'admin.donate.promotions',
                    'label' => 'Promoções de Doação',
                    'icon' => 'percent'
                ]) ?>

                <?= view('panels.admin._components.link', [
                    'route' => 'admin.streamers',
                    'label' => 'Streamers',
                    'icon' => 'radio'
                ]) ?>

            </div>

        </div>

        <div>

            <p class="mb-2 px-2.5 text-[11px] font-medium uppercase tracking-wider text-[#737373]">
                Aparência
            </p>

            <div class="space-y-0.5">

                <?= view('panels.admin._components.link', [
                    'route' => 'admin.config.themes',
                    'label' => 'Temas',
                    'icon' => 'palette'
                ]) ?>

                <?php if (class_exists(\MUCRM\modules\studio\handlers\studio_handler::class)): ?>
                    <?= view('panels.admin._components.link', [
                        'route' => 'studio',
                        'label' => 'MUCRM Editor',
                        'icon' => 'code'
                    ]) ?>
                <?php endif; ?>

            </div>

        </div>

        <div>

            <p class="mb-2 px-2.5 text-[11px] font-medium uppercase tracking-wider text-[#737373]">
                Gestão de Jogo
            </p>

            <div class="space-y-0.5">

                <?= view('panels.admin._components.link', [
                    'route' => 'admin.accounts',
                    'label' => 'Contas',
                    'icon' => 'users'
                ]) ?>

                <?= view('panels.admin._components.link', [
                    'route' => 'admin.characters',
                    'label' => 'Personagens',
                    'icon' => 'swords'
                ]) ?>

                <?= view('panels.admin._components.link', [
                    'route' => 'admin.item_editor',
                    'label' => 'Editor de Itens',
                    'icon' => 'wand-sparkles'
                ]) ?>

            </div>

        </div>

        <div>

            <p class="mb-2 px-2.5 text-[11px] font-medium uppercase tracking-wider text-[#737373]">
                Conteúdo & Loja
            </p>

            <div class="space-y-0.5">

                <?= view('panels.admin._components.link', [
                    'route' => 'admin.packages',
                    'label' => 'Pacotes VIP & Moedas',
                    'icon' => 'package'
                ]) ?>

                <?= view('panels.admin._components.link', [
                    'route' => 'admin.roulette',
                    'label' => 'Roleta da Sorte',
                    'icon' => 'dices'
                ]) ?>

                <?= view('panels.admin._components.link', [
                    'route' => 'admin.raffles',
                    'label' => 'Sorteios',
                    'icon' => 'trophy'
                ]) ?>

                <?= view('panels.admin._components.link', [
                    'route' => 'admin.auction',
                    'label' => 'Leilões',
                    'icon' => 'gavel'
                ]) ?>

                <?= view('panels.admin._components.link', [
                    'route' => 'admin.prizes',
                    'label' => 'Prêmios dos Jogadores',
                    'icon' => 'gift'
                ]) ?>

                <?= view('panels.admin._components.link', [
                    'route' => 'admin.sliders',
                    'label' => 'Sliders',
                    'icon' => 'image'
                ]) ?>

                <?= view('panels.admin._components.link', [
                    'route' => 'admin.downloads',
                    'label' => 'Downloads',
                    'icon' => 'download-cloud'
                ]) ?>

                <?= view('panels.admin._components.link', [
                    'route' => 'admin.shoppings',
                    'label' => 'Shopping',
                    'icon' => 'shopping-cart'
                ]) ?>

                <?= view('panels.admin._components.link', [
                    'route' => 'admin.shoppings.combo.index',
                    'label' => 'Shopping Combo',
                    'icon' => 'shopping-cart'
                ]) ?>

                <?= view('panels.admin._components.link', [
                    'route' => 'admin.recycle.rules',
                    'label' => 'Reciclagem de Itens',
                    'icon' => 'recycle'
                ]) ?>

                <?php if (config('app.plugins.workshop.active') ?? config('app.plugins.workshop')): ?>
                    <?= view('panels.admin._components.link', [
                        'route' => 'admin.workshop',
                        'label' => 'Oficina',
                        'icon' => 'hammer'
                    ]) ?>
                <?php endif; ?>

                <?php if (config('app.plugins.shop_guardian')): ?>

                    <?= view('panels.admin._components.link', [
                        'route' => 'admin.guardian.packages',
                        'label' => 'Shop Guardian',
                        'icon' => 'shield-check'
                    ]) ?>

                <?php endif; ?>

            </div>

        </div>

    </nav>

    <div class="shrink-0 border-t border-[#222222] p-3">

        <div class="flex items-center gap-2.5 px-1.5 py-1">

            <div class="flex size-8 shrink-0 items-center justify-center rounded-md border border-[#222222] bg-[#111111]">

                <span class="text-[10px] font-semibold text-[#FAFAFA]">
                    ADM
                </span>

            </div>

            <div class="min-w-0 flex-1">

                <p class="truncate text-xs font-medium text-[#FAFAFA]">
                    Administração
                </p>

                <p class="truncate text-xs text-[#737373]">
                    Painel de controle
                </p>

            </div>

            <a href="<?= e(to('admin.logout')) ?>" title="Sair do painel" aria-label="Sair do painel"
                class="flex size-8 shrink-0 items-center justify-center rounded-md text-[#737373] transition-colors hover:bg-[#171717] hover:text-red-400">

                <i data-lucide="log-out" class="size-4"></i>

            </a>

        </div>

    </div>

</aside>