<?php

/**
 * Todos os direitos reservados. Licenciado pela MUCRM.
 * Em caso de dúvidas, acesse: https://mucrm.com.br/docs
 */

namespace MUCRM\modules\account\models;

use MUCRM\engine\auth\concerns\has_api_tokens;
use MUCRM\engine\database\schema;
use MUCRM\modules\donate\models\donation;
use MUCRM\modules\market\models\{market_character, market_item};
use MUCRM\modules\streamer\models\streamer;

/**
 * Conta do jogo (tabela MEMB_INFO, chave memb___id): é o usuário logado no site.
 *
 * Relações com personagens, baú, saldos (CashShopData, PcPointData), status de conexão, tickets,
 * doações, perfil de streamer e anúncios no mercado.
 */
class user extends schema
{
    use has_api_tokens;

    protected string $table = 'MEMB_INFO';

    protected array $allow = [
        'memb___id',
        'memb__pwd',
        'memb_name',
        'mail_addr',
        'AccountExpireDate',
        'vip',
        'streamer_active',
        'streamer_percentage',
    ];

    protected array $deny = [
        'memb__pwd',
    ];

    protected string $primaryKey = 'memb___id';

    protected bool $timestamps = false;

    protected array $allowLazy = [];

    protected array $guarded = [];

    protected $casts = [
        'AccountExpireDate' => 'datetime',
        'is_subadmin' => 'boolean'
    ];

    protected $hidden = [
        'memb__pwd',
    ];

    public function characters()
    {
        return $this->has_many(character::class, 'AccountID', 'memb___id');
    }

    public function warehouse()
    {
        return $this->has_one(warehouse::class, 'AccountID', 'memb___id');
    }

    public function cash_shop_data()
    {
        return $this->has_one(cash_shop_data::class, 'AccountID', 'memb___id');
    }

    public function memb_stat()
    {
        return $this->has_one(memb_stat::class, 'memb___id', 'memb___id');
    }

    public function account_character()
    {
        return $this->has_one(account_character::class, 'Id', 'memb___id');
    }

    /** Plano VIP da conta (valor da coluna app.vip.column; 0 = gratuito). */
    public function account_plan(): int
    {
        $vipColumn = config('app.vip.column');

        return (int) ($this->attributes[$vipColumn] ?? 0);
    }

    /** Se a conta está conectada no jogo agora (consulta direta em MEMB_STAT, sem cache). */
    public function account_is_connected(): bool
    {
        // Query leve e sempre fresca (ConnectStat só) — usada em locks do baú/mercado.
        $stat = memb_stat::query()
            ->select('ConnectStat')
            ->where('memb___id', $this->memb___id)
            ->first();

        return (int) ($stat->ConnectStat ?? 0) === 1;
    }

    public function tickets()
    {
        return $this->has_many(ticket::class, 'memb___id', 'memb___id');
    }

    /**
     * Saldo de todas as moedas de config('user.coins'): lista de ['name', 'value', 'coin' =>
     * índice].
     */
    public function get_coins()
    {
        $this->load('cash_shop_data', 'pc_point_data');

        $coinsConfig = config('user.coins') ?: [];
        $results     = [];
        $columnsMemb = [];

        foreach ($coinsConfig as $coin) {
            if ($coin['table'] === 'MEMB_INFO') {
                $columnsMemb[] = $coin['column'];
            }
        }

        $columnsString = implode(', ', $columnsMemb);
        $membInfoData  = null;

        if (!empty($columnsMemb)) {
            try {
                $membInfoData = user::query()->select($columnsString)->where("memb___id", $this->memb___id)->first();
            } catch (\Throwable) {
                $membInfoData = null;
            }
        }

        $cashShopData = $this->cash_shop_data;
        $pcPointData  = $this->pc_point_data;

        foreach ($coinsConfig as $key => $coin) {
            $value = 0;

            if ($coin['table'] === 'CashShopData' && $cashShopData) {
                $value = $cashShopData->{$coin['column']} ?? 0;
            } elseif ($coin['table'] === 'MEMB_INFO' && $membInfoData) {
                $value = $membInfoData->{$coin['column']} ?? 0;
            } elseif ($coin['table'] === 'PcPointData' && $pcPointData) {
                $value = $pcPointData->{$coin['column']} ?? 0;
            }

            $results[] = [
                'name'  => $coin['name'],
                'value' => $value,
                'coin'  => $key,
            ];
        }

        return $results;
    }

    public function pc_point_data()
    {
        return $this->has_one(pc_point_data::class, 'AccountID', 'memb___id');
    }

    public function donations()
    {
        return $this->has_many(donation::class, 'account', 'memb___id');
    }

    public function streamer()
    {
        return $this->has_one(streamer::class, 'account', 'memb___id');
    }

    /** Se a conta está marcada como streamer ativo (streamer_active). */
    public function is_streamer(): bool
    {
        return (int) ($this->streamer_active ?? 0) === 1;
    }

    public function market_characters()
    {
        return $this->has_many(market_character::class, 'username', 'memb___id');
    }

    public function market_items()
    {
        return $this->has_many(market_item::class, 'username', 'memb___id');
    }
}
