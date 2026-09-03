<nav class="border mb-2 p-0.5 py-2 border-zinc-900 bg-zinc-950">
    <ul class="flex items-center flex-wrap">
        <?php
        $currentUrl = $_SERVER['REQUEST_URI'] ?? '/';
        $links = [
            ['route' => 'home',       'label' => 'Home',       'always' => true],
            ['route' => 'register',   'label' => 'Cadastrar',  'always' => true],
            ['route' => 'download',   'label' => 'Downloads',  'always' => true],
            ['route' => 'info',       'label' => 'Informações','always' => true],
            ['route' => 'rankings',   'label' => 'Rankings',   'always' => true],
        ];

        $conditionalLinks = [];

        if (config('app.plugins.market_items.active')) {
            $conditionalLinks[] = ['route' => 'plugins.market.item', 'label' => 'Mercado'];
        }
        if (config('app.plugins.shopping')) {
            $conditionalLinks[] = ['route' => 'shoppings', 'label' => 'Shoppings'];
        }
        if (config('app.plugins.roulette.active')) {
            $conditionalLinks[] = ['route' => 'plugins.roulette', 'label' => 'Roleta'];
        }
        if (config('app.plugins.packages')) {
            $conditionalLinks[] = ['route' => 'plugins.packages', 'label' => 'Pacotes'];
        }
        if (config('app.plugins.shop_guardian')) {
            $conditionalLinks[] = ['route' => 'guardian.packages.index', 'label' => 'Pacotes Promocionais'];
        }
        if (config('app.plugins.market_character.active')) {
            $conditionalLinks[] = ['route' => 'plugins.market.character', 'label' => 'Mercado de Personagens'];
        }

        $conditionalLinks[] = ['route' => 'donation', 'label' => 'Doações VIP'];

        $allLinks = array_merge($links, $conditionalLinks);
        ?>

        <?php foreach ($allLinks as $link):
            $url = to($link['route']);
            $isActive = rtrim(parse_url($url, PHP_URL_PATH), '/') === rtrim(parse_url($currentUrl, PHP_URL_PATH), '/');
        ?>
        <li>
            <a href="<?= e($url) ?>"
                class="flex items-center p-2.5 rounded text-xs font-semibold uppercase tracking-wider transition-colors <?= $isActive
                    ? 'text-blue-400 bg-blue-950/50'
                    : 'text-zinc-400 hover:text-white hover:bg-blue-950/80 hover:text-blue-400' ?>">
                <span><?= e($link['label']) ?></span>
            </a>
        </li>
        <?php endforeach; ?>
    </ul>
</nav>
