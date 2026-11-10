<?php

namespace MUCRM\modules\shop\handlers\admin;

use MUCRM\engine\support\{request, responder};
use MUCRM\http\handler;
use MUCRM\modules\shop\models\{shop_item, shop_offer, shop_sub_category};
use MUCRM\shared\services\vault\data\shop_item_options;
use MUCRM\shared\services\vault\support\item_identity;

class item_handler extends handler
{
    protected string $layout = "panels.admin._layouts.app";

    public function __construct()
    {
        if (!config('app.plugins.shopping')) {
            res()->error('Plugin desativado')->back('admin.dashboard');
        }
    }

    public function index(request $req, responder $res, shop_sub_category $category)
    {
        $category->load('category');
        $query = $category->items()->with('proto');

        if ($req->has('search')) {
            $query->where_has('proto', function ($q) use ($req) {
                $q->where('name', 'like', '%' . $req->input('search') . '%');
            });
        }

        if ($req->has('order') && ($req->input('order') == 'asc' || $req->input('order') == 'desc')) {
            $query->order_by('price', $req->input('order'));
        } else {
            $query->order_by('price', 'desc');
        }

        if ($req->has('section')) {
            $query->where_has('proto', function ($q) use ($req) {
                $q->where('section', $req->input('section'));
            });
        }

        $items = $query->paginate(12);

        return $this->view('Shop.admin.items.index', compact('items', 'category'))->title('Itens');
    }

    public function items(request $req, responder $res, shop_sub_category $category)
    {
        $category->load('category');
        $search  = $req->input('search');
        $section = $req->input('section', 0);

        // O Fenrir continua na lista enquanto faltar alguma variante nesta subcategoria.
        $fenrir        = shop_item::where('section', item_identity::FENRIR_SECTION)->where('id_item', item_identity::FENRIR_INDEX)->first();
        $fenrirUsed    = $fenrir ? $this->fenrir_types_used($category, $fenrir->id) : [];
        $fenrirOptions = array_values(array_filter(
            shop_item_options::fenrir_options(),
            static fn (array $option) => !in_array($option['type'], $fenrirUsed, true)
        ));

        $items = shop_item::query()
            ->where("section", $section)
            ->where("name", "like", "%{$search}%")
            ->where_doesnt_have('offers', function ($q) use ($category, $fenrir, $fenrirOptions) {
                $q->where('sub_category_id', $category->id);

                if ($fenrir && $fenrirOptions !== []) {
                    $q->where('item_proto_id', '<>', $fenrir->id);
                }
            })
            ->paginate(12);

        return $this->view('Shop.admin.items.all', compact('items', 'category', 'fenrirOptions'))->title('Itens');
    }

    public function add_item(request $req, responder $res, shop_sub_category $category)
    {
        $isFenrir = shop_item_options::is_fenrir(shop_item::find($req->input('item_id')));

        $validate = $req->check([
            'item_id' => 'required|exists:mucrm_shop_items,id',
            'price'   => 'required|numeric',
            'active'  => 'nullable|boolean',
        ] + ($isFenrir ? ['fenrir_type' => 'required|in:' . implode(',', item_identity::FENRIR_TYPES)] : []));

        if ($isFenrir) {
            if (in_array($validate['fenrir_type'], $this->fenrir_types_used($category, $validate['item_id']), true)) {
                return $res->error('Esta variação do Fenrir já foi adicionada.')->back();
            }
        } elseif ($category->items()->where('item_proto_id', $validate['item_id'])->exists()) {
            return $res->error('Este item já foi adicionado.')->back();
        }

        $category->items()->create([
            'item_proto_id' => $validate['item_id'],
            'price'         => $validate['price'],
            'active'        => $validate['active'] ?? false,
        ] + ($isFenrir ? ['fenrir_type' => $validate['fenrir_type']] : []));

        return $res->success('Item adicionado com sucesso')->back();
    }

    public function update(request $req, responder $res, shop_offer $offer)
    {
        $validate = $req->check([
            'price'  => 'required|numeric',
            'active' => 'nullable|boolean',
        ]);

        $validate['active'] = isset($validate['active']) && $validate['active'] == 1 ? 1 : 0;

        $offer->update($validate);

        return $res->success('Item atualizado com sucesso')->back();
    }

    public function delete(request $req, responder $res, shop_offer $offer)
    {
        $offer->delete();

        return $res->success('Item deletado com sucesso')->back();
    }

    /**
     * Variantes do Fenrir que a subcategoria já vende.
     *
     * @return list<string>
     */
    private function fenrir_types_used(shop_sub_category $category, int|string $protoId): array
    {
        $types = [];

        foreach ($category->items()->where('item_proto_id', $protoId)->get() as $offer) {
            $types[] = shop_item_options::fenrir_offer_type($offer);
        }

        return $types;
    }
}
