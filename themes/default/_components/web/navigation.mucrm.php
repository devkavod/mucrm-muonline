<nav class="w-full border border-zinc-900 bg-zinc-950 p-1 mb-3 font-sans select-none">
    <ul class="flex items-center flex-wrap gap-1">
        <li>
            <a href="<?= e(to('home')) ?>"
                class="flex items-center p-2 rounded-md text-xs font-semibold uppercase tracking-wider transition-colors <?= to('home')->is_route()
                                                                                                                                    ? 'text-blue-400 bg-blue-950/40 border border-blue-500/30'
                                                                                                                                    : 'text-zinc-400 hover:text-white hover:bg-zinc-900 border border-transparent' ?>">
                <span>Home</span>
            </a>
        </li>

        <li>
            <a href="<?= e(to('register')) ?>"
                class="flex items-center p-2 rounded-md text-xs font-semibold uppercase tracking-wider transition-colors <?= to('register')->is_route()
                                                                                                                                    ? 'text-blue-400 bg-blue-950/40 border border-blue-500/30'
                                                                                                                                    : 'text-zinc-400 hover:text-white hover:bg-zinc-900 border border-transparent' ?>">
                <span>Cadastrar</span>
            </a>
        </li>

        <li>
            <a href="<?= e(to('download')) ?>"
                class="flex items-center p-2 rounded-md text-xs font-semibold uppercase tracking-wider transition-colors <?= to('download')->is_route()
                                                                                                                                    ? 'text-blue-400 bg-blue-950/40 border border-blue-500/30'
                                                                                                                                    : 'text-zinc-400 hover:text-white hover:bg-zinc-900 border border-transparent' ?>">
                <span>Downloads</span>
            </a>
        </li>

        <li>
            <a href="<?= e(to('info')) ?>"
                class="flex items-center p-2 rounded-md text-xs font-semibold uppercase tracking-wider transition-colors <?= to('info')->is_route()
                                                                                                                                    ? 'text-blue-400 bg-blue-950/40 border border-blue-500/30'
                                                                                                                                    : 'text-zinc-400 hover:text-white hover:bg-zinc-900 border border-transparent' ?>">
                <span>Informações</span>
            </a>
        </li>

        <li>
            <a href="<?= e(to('rankings')) ?>"
                class="flex items-center p-2 rounded-md text-xs font-semibold uppercase tracking-wider transition-colors <?= to('rankings')->is_route()
                                                                                                                                    ? 'text-blue-400 bg-blue-950/40 border border-blue-500/30'
                                                                                                                                    : 'text-zinc-400 hover:text-white hover:bg-zinc-900 border border-transparent' ?>">
                <span>Rankings</span>
            </a>
        </li>

        <li>
            <a href="<?= e(to('plugins.forum')) ?>"
                class="flex items-center p-2 rounded-md text-xs font-semibold uppercase tracking-wider transition-colors <?= to('plugins.forum')->is_route()
                                                                                                                                    ? 'text-blue-400 bg-blue-950/40 border border-blue-500/30'
                                                                                                                                    : 'text-zinc-400 hover:text-white hover:bg-zinc-900 border border-transparent' ?>">
                <span>Fórum</span>
            </a>
        </li>

        <?php if (config('app.plugins.market_items.active')): ?>
            <li>
                <a href="<?= e(to('plugins.market.item')) ?>"
                    class="flex items-center p-2 rounded-md text-xs font-semibold uppercase tracking-wider transition-colors <?= to('plugins.market.item')->is_route()
                                                                                                                                        ? 'text-blue-400 bg-blue-950/40 border border-blue-500/30'
                                                                                                                                        : 'text-zinc-400 hover:text-white hover:bg-zinc-900 border border-transparent' ?>">
                    <span>Mercado</span>
                </a>
            </li>
        <?php endif; ?>

        <?php if (config('app.plugins.shopping')): ?>
            <li>
                <a href="<?= e(to('shoppings')) ?>"
                    class="flex items-center p-2 rounded-md text-xs font-semibold uppercase tracking-wider transition-colors <?= to('shoppings')->is_route()
                                                                                                                                        ? 'text-blue-400 bg-blue-950/40 border border-blue-500/30'
                                                                                                                                        : 'text-zinc-400 hover:text-white hover:bg-zinc-900 border border-transparent' ?>">
                    <span>Shoppings</span>
                </a>
            </li>
        <?php endif; ?>

        <?php if (config('app.plugins.roulette.active')): ?>
            <li>
                <a href="<?= e(to('plugins.roulette')) ?>"
                    class="flex items-center p-2 rounded-md text-xs font-semibold uppercase tracking-wider transition-colors <?= to('plugins.roulette')->is_route()
                                                                                                                                        ? 'text-blue-400 bg-blue-950/40 border border-blue-500/30'
                                                                                                                                        : 'text-zinc-400 hover:text-white hover:bg-zinc-900 border border-transparent' ?>">
                    <span>Roleta</span>
                </a>
            </li>
        <?php endif; ?>

        <li>
            <a href="<?= e(to('plugins.raffles')) ?>"
                class="flex items-center p-2 rounded-md text-xs font-semibold uppercase tracking-wider transition-colors <?= to('plugins.raffles')->is_route()
                                                                                                                                    ? 'text-blue-400 bg-blue-950/40 border border-blue-500/30'
                                                                                                                                    : 'text-zinc-400 hover:text-white hover:bg-zinc-900 border border-transparent' ?>">
                <span>Sorteios</span>
            </a>
        </li>

        <?php if (config('app.plugins.packages')): ?>
            <li>
                <a href="<?= e(to('plugins.packages')) ?>"
                    class="flex items-center p-2 rounded-md text-xs font-semibold uppercase tracking-wider transition-colors <?= to('plugins.packages')->is_route()
                                                                                                                                        ? 'text-blue-400 bg-blue-950/40 border border-blue-500/30'
                                                                                                                                        : 'text-zinc-400 hover:text-white hover:bg-zinc-900 border border-transparent' ?>">
                    <span>Pacotes</span>
                </a>
            </li>
        <?php endif; ?>

        <?php if (config('app.plugins.shop_guardian')): ?>
            <li>
                <a href="<?= e(to('guardian.packages.index')) ?>"
                    class="flex items-center p-2 rounded-md text-xs font-semibold uppercase tracking-wider transition-colors <?= to('guardian.packages.index')->is_route()
                                                                                                                                        ? 'text-blue-400 bg-blue-950/40 border border-blue-500/30'
                                                                                                                                        : 'text-zinc-400 hover:text-white hover:bg-zinc-900 border border-transparent' ?>">
                    <span>Pacotes Promocionais</span>
                </a>
            </li>
        <?php endif; ?>

        <?php if (config('app.plugins.market_character.active')): ?>
            <li>
                <a href="<?= e(to('plugins.market.character')) ?>"
                    class="flex items-center p-2.5 rounded-md text-xs font-semibold uppercase tracking-wider transition-colors <?= to('plugins.market.character')->is_route()
                                                                                                                                        ? 'text-blue-400 bg-blue-950/40 border border-blue-500/30'
                                                                                                                                        : 'text-zinc-400 hover:text-white hover:bg-zinc-900 border border-transparent' ?>">
                    <span>Mercado de Personagens</span>
                </a>
            </li>
        <?php endif; ?> 

        <li>
            <a href="<?= e(to('donation')) ?>"
                class="flex items-center p-2 rounded-md text-xs font-semibold uppercase tracking-wider transition-colors <?= to('donation')->is_route()
                                                                                                                                    ? 'text-blue-400 bg-blue-950/40 border border-blue-500/30'
                                                                                                                                    : 'text-zinc-400 hover:text-white hover:bg-zinc-900 border border-transparent' ?>">
                <span>Doações VIP</span>
            </a>
        </li>
    </ul>
</nav>