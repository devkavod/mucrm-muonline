<nav class="border mb-2 p-0.5 py-2 border-zinc-900 bg-zinc-950">
    <ul class="flex items-center">
        <li>
            <a href="<?= e(to('home')) ?>"
                class="flex items-center p-2.5 rounded text-zinc-400 hover:text-white hover:bg-blue-950/80 hover:text-blue-400 transition-colors">
                <span class="text-xs font-semibold uppercase tracking-wider">Home</span>
            </a>
        </li>

        <li>
            <a href="<?= e(to('register')) ?>"
                class="flex items-center p-2.5 rounded text-zinc-400 hover:text-white hover:bg-blue-950/80 hover:text-blue-400 transition-colors">
                <span class="text-xs font-semibold uppercase tracking-wider">Cadastrar</span>
            </a>
        </li>

        <li>
            <a href="<?= e(to('download')) ?>"
                class="flex items-center p-2.5 rounded text-zinc-400 hover:text-white hover:bg-blue-950/80 hover:text-blue-400 transition-colors">
                <span class="text-xs font-semibold uppercase tracking-wider">Downloads</span>
            </a>
        </li>

        <li>
            <a href="<?= e(to('info')) ?>"
                class="flex items-center p-2.5 rounded text-zinc-400 hover:text-white hover:bg-blue-950/80 hover:text-blue-400 transition-colors">
                <span class="text-xs font-semibold uppercase tracking-wider">Informações</span>
            </a>
        </li>

        <li>
            <a href="<?= e(to('rankings')) ?>"
                class="flex items-center p-2.5 rounded text-zinc-400 hover:text-white hover:bg-blue-950/80 hover:text-blue-400 transition-colors">
                <span class="text-xs font-semibold uppercase tracking-wider">Rankings</span>
            </a>
        </li>

        <?php if (config('app.plugins.market_items.active')): ?>
            <li>
                <a href="<?= e(to('plugins.market.item')) ?>"
                    class="flex items-center p-2.5 rounded text-zinc-400 hover:text-white hover:bg-blue-950/80 hover:text-blue-400 transition-colors">
                    <span class="text-xs font-semibold uppercase tracking-wider">Mercado</span>
                </a>
            </li>
        <?php endif; ?>

        <?php if (config('app.plugins.shopping')): ?>
            <li>
                <a href="<?= e(to('shoppings')) ?>"
                    class="flex items-center p-2.5 rounded text-zinc-400 hover:text-white hover:bg-blue-950/80 hover:text-blue-400 transition-colors">
                    <span class="text-xs font-semibold uppercase tracking-wider">Shoppings</span>
                </a>
            </li>
        <?php endif; ?>

        <?php if (config('app.plugins.roulette.active')): ?>
            <li>
                <a href="<?= e(to('plugins.roulette')) ?>"
                    class="flex items-center p-2.5 rounded text-zinc-400 hover:text-white hover:bg-blue-950/80 hover:text-blue-400 transition-colors">
                    <span class="text-xs font-semibold uppercase tracking-wider">Roleta</span>
                </a>
            </li>
        <?php endif; ?>

        <?php if (config('app.plugins.packages')): ?>
            <li>
                <a href="<?= e(to('plugins.packages')) ?>"
                    class="flex items-center p-2.5 rounded text-zinc-400 hover:text-white hover:bg-blue-950/80 hover:text-blue-400 transition-colors">
                    <span class="text-xs font-semibold uppercase tracking-wider">Pacotes</span>
                </a>
            </li>
        <?php endif; ?>

        <?php if (config('app.plugins.shop_guardian')): ?>
            <li>
                <a href="<?= e(to('guardian.packages.index')) ?>"
                    class="flex items-center p-2.5 rounded text-zinc-400 hover:text-white hover:bg-blue-950/80 hover:text-blue-400 transition-colors">
                    <span class="text-xs font-semibold uppercase tracking-wider">Pacotes Promocionais</span>
                </a>
            </li>
        <?php endif; ?>

        <?php if (config('app.plugins.market_character.active')): ?>
            <li>
                <a href="<?= e(to('plugins.market.character')) ?>"
                    class="flex items-center p-2.5 rounded text-zinc-400 hover:text-white hover:bg-blue-950/80 hover:text-blue-400 transition-colors">
                    <span class="text-xs font-semibold uppercase tracking-wider">Mercado de Personagens</span>
                </a>
            </li>
        <?php endif; ?>

        <li>
            <a href="<?= e(to('donation')) ?>"
                class="flex items-center p-2.5 rounded text-zinc-400 hover:text-white hover:bg-blue-950/80 hover:text-blue-400 transition-colors">
                <span class="text-xs font-semibold uppercase tracking-wider">Doações VIP</span>
            </a>
        </li>
    </ul>
</nav>