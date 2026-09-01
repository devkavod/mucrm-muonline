<div class="fixed top-0 bg-white p-2 left-0 w-full flex-items justify-center gap-8 z-[99]">
    <nav class="flex items-center justify-between max-w-7xl w-full mx-auto gap-8">
        <img src="<?= e(src('images/icon.png')) ?>" class="h-12" />
        <ul class="flex items-center gap-8">
            <li>
                <a
                    class="text-xs font-semibold text-zinc-600 hover:text-zinc-400 uppercase tracking-widest transition"
                    href="<?= e(to('home')) ?>">Home</a>
            </li>
            <li>
                <a
                    class="text-xs font-semibold text-zinc-600 hover:text-zinc-400 uppercase tracking-widest transition"
                    href="<?= e(to('register')) ?>">Cadastro</a>
            </li>
            <li>
                <a
                    class="text-xs font-semibold text-zinc-600 hover:text-zinc-400 uppercase tracking-widest transition"
                    href="<?= e(to('download')) ?>">Download</a>
            </li>
            <li>
                <a
                    class="text-xs font-semibold text-zinc-600 hover:text-zinc-400 uppercase tracking-widest transition"
                    href="<?= e(to('info')) ?>">Infos</a>
            </li>
            <li>
                <a
                    class="text-xs font-semibold text-zinc-600 hover:text-zinc-400 uppercase tracking-widest transition"
                    href="<?= e(to('rankings')) ?>">Rankings</a>
            </li>
            <?php if (config('app.plugins.market_items.active')): ?>
            <li>
                <a
                    class="text-xs font-semibold text-zinc-600 hover:text-zinc-400 uppercase tracking-widest transition"
                    href="<?= e(to('plugins.market.item')) ?>">Mercado</a>
            </li>
            <?php endif; ?>
            <?php if (config('app.plugins.shopping')): ?>
            <li>
                <a
                    class="text-xs font-semibold text-zinc-600 hover:text-zinc-400 uppercase tracking-widest transition"
                    href="<?= e(to('shoppings')) ?>">Shoppings</a>
            </li>
            <?php endif; ?>
            <?php if (config('app.plugins.roulette.active')): ?>
            <li>
                <a
                    class="text-xs font-semibold text-zinc-600 hover:text-zinc-400 uppercase tracking-widest transition"
                    href="<?= e(to('plugins.roulette')) ?>">Roleta</a>
            </li>
            <?php endif; ?>
            <?php if (config('app.plugins.packages')): ?>
            <li>
                <a
                    class="text-xs font-semibold text-zinc-600 hover:text-zinc-400 uppercase tracking-widest transition"
                    href="<?= e(to('plugins.packages')) ?>">Pacotes</a>
            </li>
            <?php endif; ?>
            <?php if (config('app.plugins.roulette.active')): ?>
            <li>
                <a
                    class="text-xs font-semibold text-zinc-600 hover:text-zinc-400 uppercase tracking-widest transition"
                    href="<?= e(to('plugins.roulette')) ?>">Roleta</a>
            </li>
            <?php endif; ?>
            <?php if (config('app.plugins.shop_guardian')): ?>
            <li>
                <a
                    class="text-xs font-semibold text-zinc-600 hover:text-zinc-400 uppercase tracking-widest transition"
                    href="<?= e(to('guardian.packages.index')) ?>">Pacotes Promocionais</a>
            </li>
            <?php endif; ?>
            <?php if (config('app.plugins.market_character.active')): ?>
            <li>
                <a
                    class="text-xs font-semibold text-zinc-600 hover:text-zinc-400 uppercase tracking-widest transition"
                    href="<?= e(to('plugins.market.character')) ?>">Mercado de Personagens</a>
            </li>
            <?php endif; ?>
            <li>
                <a
                    class="text-xs font-semibold text-zinc-600 hover:text-zinc-400 uppercase tracking-widest transition"
                    href="<?= e(to('donation')) ?>">Doação</a>
            </li>
        </ul>
    </nav>
</div>