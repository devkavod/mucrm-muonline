<?php

namespace MUCRM\modules\shop\handlers;

use MUCRM\http\handler;
use MUCRM\modules\shop\models\{shop_category, shop_combo_category};

class web_handler extends handler
{
    protected string $layout = "_layouts.app";

    public function index()
    {
        $shoppings       = shop_category::where('active', true)->get();
        $shoppings_combo = shop_combo_category::where('active', true)->get();

        $this->title('Loja');

        return $this->inertia('shop.shopping', [
            'shoppings'       => $shoppings,
            'shoppings_combo' => $shoppings_combo,
        ]);
    }
}
