<?php

namespace MUCRM\modules\shop\handlers;

use MUCRM\http\handler;
use MUCRM\modules\shop\models\{shop_category, shop_combo_category};

/**
 * Página inicial da loja (/shoppings): shoppings de itens e de combos ativos.
 */
class web_handler extends handler
{
    protected string $layout = "_layouts.app";

    /** GET /shoppings: lista os shoppings ativos. */
    public function index()
    {
        $shoppings       = shop_category::where('active', true)->get();
        $shoppings_combo = shop_combo_category::where('active', true)->get();

        return $this->view('Shop.shopping', [
            'shoppings'       => $shoppings,
            'shoppings_combo' => $shoppings_combo,
        ])->title('Loja');
    }
}
