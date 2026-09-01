<?php

/**
 * Todos os direitos reservados. Licenciado pela MUCRM.
 * Em caso de dúvidas, acesse: https://mucrm.com.br/docs
 */
namespace MUCRM\account\models;

use MUCRM\engine\database\schema;
use MUCRM\engine\auth\concerns\has_api_tokens;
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
    ];

    protected $hidden = [
        'memb__pwd',
    ];

    public function characters()
    {
        return $this->attach_many(character::class, 'AccountID', 'memb___id');
    }

    public function warehouse()
    {
        return $this->attach_one(warehouse::class, 'AccountID', 'memb___id');
    }

    public function cashShopData()
    {
        return $this->attach_one(cash_shop_data::class, 'AccountID', 'memb___id');
    }

    public function memb_stat()
    {
        return $this->attach_one(memb_stat::class, 'memb___id', 'memb___id');
    }

    public function account_character()
    {
        return $this->attach_one(account_character::class, 'Id', 'memb___id');
    }

    public function account_plan(): int
    {
        $vipColumn = config('app.vip.column');

        return (int) ($this->attributes[$vipColumn] ?? 0);
    }

    public function account_is_connected()
    {
        return (bool) $this->membStat->ConnectStat == 1 ? true : false;
    }

    public function tickets()
    {
        return $this->attach_many(ticket::class, 'memb___id', 'memb___id');
    }

    public function get_coins()
    {

        $coinsConfig = config('user.coins') ?: [];
        $results     = [];
        $columnsMemb = [];

        foreach ($coinsConfig as $coin) {
            if ($coin['table'] === 'MEMB_INFO') {
                $columnsMemb[] = $coin['column'];
            }
        }

        $columnsString = implode(', ', $columnsMemb);
        $membInfoData  = !empty($columnsMemb)
            ? User::query()->select($columnsString)->where("memb___id", $this->memb___id)->first()
            : null;

        $cashShopData = $this->cashShopData;
        $pcPointData = $this->pcPointData;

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
        return $this->attach_one(pc_point_data::class, 'AccountID', 'memb___id');
    }

    public function donations()
    {
        return $this->attach_many(donation::class, 'account', 'memb___id');
    }

    public function market_characters()
    {
        return $this->attach_many(market_character::class, 'username', 'memb___id');
    }

    public function market_items()
    {
        return $this->attach_many(market_item::class, 'username', 'memb___id');
    }

}
