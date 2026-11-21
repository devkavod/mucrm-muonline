<aside x-data="{ openSettings: false }" :class="sidebar ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
    class="fixed inset-y-0 left-0 z-50 flex w-72 flex-col border-r border-[#E8E8EB] bg-[#FCFCFD] shadow-2xl shadow-zinc-900/10 transition-transform duration-300 ease-in-out lg:shadow-none">

    <div class="flex h-20 shrink-0 items-center justify-between gap-3 border-b border-[#EAEAEF] px-5">

        <div class="flex min-w-0 items-center gap-3">

            <div class="flex size-11 shrink-0 items-center justify-center rounded-lg bg-[#18181B]">

                <span class="text-xs font-black tracking-tight text-white">
                    MU<span class="text-[#F97316]">CRM</span>
                </span>

            </div>

            <div class="min-w-0">

                <h2 class="text-sm font-bold tracking-tight text-[#18181B]">
                    MUCRM
                </h2>

                <p class="mt-0.5 text-xs font-medium text-[#898993]">
                    Game Framework
                </p>

            </div>

        </div>

        <button type="button" @click="sidebar = false"
            class="flex size-9 shrink-0 items-center justify-center rounded-md border border-[#E8E8EB] text-[#71717A] transition-colors hover:bg-[#F3F3F5] hover:text-[#18181B] lg:hidden">

            <i data-lucide="x" class="size-4"></i>

        </button>

    </div>

    <div class="shrink-0 border-b border-[#EAEAEF] px-4 py-4">

        <form action="<?= e(to('admin.accounts')) ?>" method="GET" class="w-full">

            <label for="admin-account-search" class="mb-2 block px-1 text-xs font-semibold text-[#71717A]">

                Busca rápida

            </label>

            <div class="relative">

                <input id="admin-account-search" type="text" name="search" placeholder="Buscar conta..."
                    class="h-11 w-full rounded-lg border border-[#E5E5E9] bg-[#F5F5F7] pl-3.5 pr-12 text-sm text-[#18181B] outline-none transition-colors placeholder:text-[#A1A1AA] hover:border-[#D4D4D8] focus:border-[#F97316] focus:bg-white" />

                <button type="submit" aria-label="Buscar conta"
                    class="absolute right-1 top-1 flex size-9 cursor-pointer items-center justify-center rounded-md bg-[#18181B] text-white transition-colors hover:bg-[#F97316]">

                    <i data-lucide="arrow-right" class="size-4"></i>

                </button>

            </div>

        </form>

    </div>

    <nav class="custom-scrollbar min-h-0 flex-1 space-y-6 overflow-y-auto px-3 py-5 [&_a]:rounded-lg">

        <div>

            <p class="mb-2 px-3 text-xs font-bold uppercase tracking-wider text-[#A1A1AA]">
                Principal
            </p>

            <div class="space-y-1">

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
                            ? 'bg-[#F1F1F3] text-[#18181B]'
                            : 'text-[#62626D] hover:bg-[#F1F1F3] hover:text-[#18181B]'"
                        class="flex min-h-11 w-full cursor-pointer items-center justify-between gap-3 rounded-lg px-3 py-2.5 text-left text-sm font-medium transition-colors">

                        <span class="flex min-w-0 items-center gap-3">

                            <i data-lucide="settings" class="size-4 shrink-0"></i>

                            <span>
                                Configurações
                            </span>

                        </span>

                        <i data-lucide="chevron-down" :class="openSettings ? 'rotate-180' : ''"
                            class="size-4 shrink-0 text-[#A1A1AA] transition-transform duration-200">
                        </i>

                    </button>

                    <ul x-show="openSettings" x-collapse x-cloak
                        class="ml-5 mt-1 space-y-1 overflow-hidden border-l border-[#E4E4E7] pl-2">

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

            </div>

        </div>

        <div>

            <p class="mb-2 px-3 text-xs font-bold uppercase tracking-wider text-[#A1A1AA]">
                Gestão de Jogo
            </p>

            <div class="space-y-1">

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

            </div>

        </div>

        <div>

            <p class="mb-2 px-3 text-xs font-bold uppercase tracking-wider text-[#A1A1AA]">
                Conteúdo & Loja
            </p>

            <div class="space-y-1">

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

    <div class="shrink-0 border-t border-[#EAEAEF] bg-white p-3">

        <div class="flex items-center gap-3 rounded-lg border border-[#EAEAEF] bg-[#FAFAFB] p-3">

            <div class="flex size-10 shrink-0 items-center justify-center rounded-lg bg-[#F1F1F3]">

                <span class="text-xs font-black text-[#27272A]">
                    ADM
                </span>

            </div>

            <div class="min-w-0 flex-1">

                <p class="truncate text-xs font-bold text-[#27272A]">
                    Administração
                </p>

                <p class="mt-1 truncate text-xs text-[#92929C]">
                    Painel de controle
                </p>

            </div>

            <a href="<?= e(to('admin.logout')) ?>" title="Sair do painel" aria-label="Sair do painel"
                class="flex size-9 shrink-0 items-center justify-center rounded-md text-[#92929C] transition-colors hover:bg-red-50 hover:text-red-600">

                <i data-lucide="log-out" class="size-4"></i>

            </a>

        </div>

    </div>

</aside>