<aside
    x-data="{ openSettings: false }"
    class="w-72 fixed top-0 left-0 h-screen flex flex-col bg-white border-r border-zinc-200 shadow-sm z-50 transition-all duration-300 ease-in-out lg:translate-x-0 -translate-x-full"
    :class="sidebar ? 'translate-x-0' : ''">

    <div class="lg:hidden p-4 flex items-center justify-between text-zinc-900" @click="sidebar = !sidebar">
        <span class="text-sm font-semibold">Menu</span>
        <i data-lucide="x" class="w-5 h-5"></i>
    </div>

    <div class="h-16 flex items-center px-4 border-b border-zinc-100">
        <form action="<?= e(to('admin.accounts')) ?>" method="GET" class="relative group w-full">
            <div class="relative">
                <input type="text" name="search" placeholder="Buscar login..."
                    class="w-full bg-zinc-50 border border-zinc-200 text-zinc-900 text-xs outline-none  rounded px-9 py-2 focus:outline-none focus:border-zinc-900 focus:ring-1 focus:ring-zinc-900 transition-all placeholder:text-zinc-400" />
                <div class="absolute left-3 top-1/2 -translate-y-1/2 text-zinc-400 group-focus-within:text-zinc-900 transition-colors">
                    <i data-lucide="search" class="w-4 h-4"></i>
                </div>
                <button type="submit" class="absolute right-3 top-1/2 -translate-y-1/2 bg-zinc-900 p-1 px-2  rounded text-white transition-colors">
                    <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </button>
            </div>
        </form>
    </div>

    <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-1 custom-scrollbar">
        <p class="px-3 text-[10px] font-bold text-zinc-400 uppercase tracking-widest mb-3">Principal</p>

        <?= view('panels.admin._components.link', ['route' => 'admin.dashboard', 'label' => 'Dashboard', 'icon' => 'layout-dashboard']) ?>
        <?= view('panels.admin._components.link', ['route' => 'admin.players.online', 'label' => 'Jogadores Online', 'icon' => 'users']) ?>
        <?= view('panels.admin._components.link', ['route' => 'admin.reports', 'label' => 'Relatórios', 'icon' => 'bar-chart-3']) ?>

        <div class="w-full">
            <button @click="openSettings = !openSettings"
                class="w-full flex items-center justify-between px-3 py-2.5 rounded text-zinc-600 hover:bg-zinc-100 hover:text-zinc-900 transition-all text-sm font-medium focus:outline-none">
                <div class="flex items-center gap-2">
                    <i data-lucide="settings" class="w-5 h-5"></i>
                    <span>Configurações</span>
                </div>
                <i data-lucide="chevron-down" class="w-4 h-4 transition-transform duration-200" :class="openSettings ? 'rotate-180' : ''"></i>
            </button>

            <ul x-show="openSettings"
                x-collapse
                class="pl-4 mt-1 space-y-0.5 overflow-hidden">
                <?= view('panels.admin._components.link', ['route' => 'admin.config.website', 'label' => 'Configurações do Site', 'icon' => 'globe']) ?>
                <?= view('panels.admin._components.link', ['route' => 'admin.config.character', 'label' => 'Personagens', 'icon' => 'swords']) ?>
                <?= view('panels.admin._components.link', ['route' => 'admin.config.maps', 'label' => 'Mapas', 'icon' => 'map']) ?>
                <?= view('panels.admin._components.link', ['route' => 'admin.config.ranking', 'label' => 'Rankings', 'icon' => 'trophy']) ?>
                <?= view('panels.admin._components.link', ['route' => 'admin.config.user', 'label' => 'Usuário', 'icon' => 'users']) ?>
                <?= view('panels.admin._components.link', ['route' => 'admin.config.plugin', 'label' => 'Plugin', 'icon' => 'plug']) ?>
                <?= view('panels.admin._components.link', ['route' => 'admin.config.gate', 'label' => 'Redes Sociais', 'icon' => 'globe']) ?>
                <?= view('panels.admin._components.link', ['route' => 'admin.config.events', 'label' => 'Eventos Automático', 'icon' => 'calendar-days']) ?>
            </ul>
        </div>

        <?= view('panels.admin._components.link', ['route' => 'admin.posts', 'label' => 'Notícias', 'icon' => 'newspaper']) ?>
        <?= view('panels.admin._components.link', ['route' => 'admin.tickets.index', 'label' => 'Suporte', 'icon' => 'headset']) ?>

        <p class="px-3 text-[10px] font-bold text-zinc-400 uppercase tracking-widest mt-8 mb-3">Gestão de Jogo</p>

        <?= view('panels.admin._components.link', ['route' => 'admin.accounts', 'label' => 'Contas', 'icon' => 'users']) ?>
        <?= view('panels.admin._components.link', ['route' => 'admin.characters', 'label' => 'Personagens', 'icon' => 'swords']) ?>

        <p class="px-3 text-[10px] font-bold text-zinc-400 uppercase tracking-widest mt-8 mb-3">Conteúdo & Loja</p>

        <?= view('panels.admin._components.link', ['route' => 'admin.packages', 'label' => 'Pacotes VIP & Moedas', 'icon' => 'package']) ?>
        <?= view('panels.admin._components.link', ['route' => 'admin.roulette', 'label' => 'Roleta da Sorte', 'icon' => 'dices']) ?>
        <?= view('panels.admin._components.link', ['route' => 'admin.sliders', 'label' => 'Sliders', 'icon' => 'image']) ?>
        <?= view('panels.admin._components.link', ['route' => 'admin.downloads', 'label' => 'Downloads', 'icon' => 'download-cloud']) ?>
        <?= view('panels.admin._components.link', ['route' => 'admin.shoppings', 'label' => 'Shopping', 'icon' => 'shopping-cart']) ?>
        <?= view('panels.admin._components.link', ['route' => 'admin.shoppings.combo.index', 'label' => 'Shopping Combo', 'icon' => 'shopping-cart']) ?>
        <?= view('panels.admin._components.link', ['route' => 'admin.recycle.rules', 'label' => 'Reciclagem de Itens', 'icon' => 'recycle']) ?>
        <?php if (config('app.plugins.shop_guardian')): ?>
        <?= view('panels.admin._components.link', ['route' => 'admin.guardian.packages', 'label' => 'Shop Guardian', 'icon' => 'shield-check']) ?>
        <?php endif; ?>
    </nav>

    <div class="p-4 border-t border-zinc-100 bg-zinc-50/50">
        <div class="flex items-center gap-3 px-2">
            <div class="w-12 h-8  rounded bg-zinc-900 flex items-center justify-center text-white text-[10px] font-bold">
                MUCRM
            </div>
            <div class="flex flex-col">
                <span class="text-zinc-900 text-xs font-semibold leading-none">Game Framework.</span>
                <span class="text-zinc-500 text-[10px] mt-1">Painel Administrador</span>
            </div>
            <a href="<?= e(to('admin.logout')) ?>" class="ml-auto text-zinc-400 hover:text-zinc-900 transition-colors">
                <i data-lucide="log-out" class="w-4 h-4"></i>
            </a>
        </div>
    </div>
</aside>