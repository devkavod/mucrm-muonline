<?php
namespace MUCRM\shop\handlers;

use MUCRM\http\handler;
use MUCRM\shop\models\{shop_category, ShopComboCategory};
class web_handler extends handler
{
    protected string $layout = "layouts.app";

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
