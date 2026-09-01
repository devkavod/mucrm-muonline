<?php

declare(strict_types=1);

/**
 * Todos os direitos reservados. Licenciado pela MUCRM.
 * Em caso de dúvidas, acesse: https://mucrm.com.br/docs
 */

namespace MUCRM\http\web\handlers;

use MUCRM\modules\account\models\user;
use MUCRM\modules\account\models\vi_curr_info;
use MUCRM\engine\date_time\time;
use MUCRM\engine\database\db;
use MUCRM\engine\support\rate_limiter;
use MUCRM\engine\support\request;
use MUCRM\engine\support\responder;
use MUCRM\http\handler;


class register_handler extends handler
{
    protected string $layout = "layouts.app";

    /**
     * Exibe o formulário de criação de conta (registro).
     *
     * @return mixed
     */
    public function index()
    {
        return $this->view("register")->title("Cadastrar");
    }

    protected array $message = [
        'account.required'               => 'Conta é obrigatória',
        'account.unique'                 => 'Conta já cadastrada',
        'email.unique'                   => 'Email já cadastrado',
        'personal_id.unique'             => 'Personal ID já cadastrado',
        'name.required'                  => 'O campo nome é obrigatório',
        'name.alpha'                     => 'O campo nome aceita somente letras',
        'name.min'                       => 'Nome deve ter pelo menos 2 caracteres',
        'name.max'                       => 'Nome deve ter no máximo 10 caracteres',
        'account.alphanumeric'           => 'Conta só aceita letras e números',
        'account.min'                    => 'Conta deve ter pelo menos 4 caracteres',
        'account.max'                    => 'Conta deve ter no máximo 10 caracteres',
        'email.email'                    => 'Email inválido',
        'email.required'                 => 'O campo email é obrigatório',
        'password.required'              => 'O campo senha é obrigatório',
        'password.min'                   => 'Senha deve ter pelo menos 6 caracteres',
        'password.max'                   => 'Senha deve ter no máximo 10 caracteres',
        'password_confirmation.required' => 'O campo senha de confirmação é obrigatório',
        'password_confirmation.min'      => 'Senha de confirmação deve ter pelo menos 6 caracteres',
        'password_confirmation.max'      => 'Senha de confirmação deve ter no máximo 10 caracteres',
        'personal_id.required'           => 'O campo Personal ID é obrigatório',
        'personal_id.numeric'            => 'Personal ID deve ser numérico',
        'personal_id.min'                => 'Personal ID deve ter 7 caracteres',
        'personal_id.max'                => 'Personal ID deve ter 7 caracteres',
        'password_confirmation.match'    => 'As senhas não coincidem',
    ];

    /**
     * Valida os dados e realiza o cadastro de uma nova conta no servidor.
     *
     * @param request $req
     * @param responder $res
     * @return mixed
     */
    public function store(request $req, responder $res)
    {
        $rate_limiter = new rate_limiter();
        $key = 'register_attempts:' . $req->ip();

        if ($rate_limiter->too_many_attempts($key, 300)) {
            $segundos = $rate_limiter->available_in($key);
            $tempo_msg = $segundos >= 60 ? floor($segundos / 60) . " minutos" : $segundos . " segundos";

            return $res->error("Tente novamente em " . $tempo_msg . ".")->back();
        }

        $validate = $req->check([
            "name"                  => "required|string|min:2|alpha|max:10",
            "account"               => "required|string|alphanumeric|min:4|max:10|unique:MEMB_INFO,memb___id",
            "email"                 => "email|unique:MEMB_INFO,mail_addr",
            "password"              => "required|string|min:6|max:10",
            "password_confirmation" => "required|string|min:6|max:10|match:password",
            'personal_id'           => 'required|numeric|min:7|max:7',
        ], $this->message);

        $sign_up = config('app.sign_up_bonus');
        $config_vip = config('app.vip');

        try {
            $message = \DB::transaction(function () use ($validate, $config_vip, $sign_up, $rate_limiter, $key) {
                $validate['AccountExpireDate'] = '1999-01-01 00:00:00';
                $name_vip = '';

                if ($sign_up['active'] ?? false) {
                    $validate[$config_vip['column']] = $sign_up['vip_type'];
                    $name_vip = $config_vip['types'][$sign_up['vip_type']] ?? 'VIP';
                    $validate['AccountExpireDate'] = time::now()->add_days($sign_up['time'])->to_sql();
                }

                $this->create_user($validate, $config_vip);
                $this->create_curr_info($validate);

                $message = 'Parabéns, conta criada com sucesso';

                if ($sign_up['active'] ?? false) {
                    $message .= "\nVocê ganhou " . $sign_up['time'] . ' dias de ' . $name_vip;
                }

                $rate_limiter->hit($key, 5);

                return $message;
            });

            return $res->success($message)->back();
        } catch (\Throwable $e) {
            return $res->error('Erro ao processar cadastro: ' . $e->getMessage())->back();
        }
    }

    /**
     * Cria os dados monetários/iniciais na tabela ViCurrInfo (se aplicável).
     *
     * @param array $validate
     * @return void
     */
    private function create_curr_info(array $validate): void
    {
        if (config('app.curr_info') && (int) config('webshop.db_version') < 2) {
            $curr_info = new vi_curr_info();
            $curr_info->create([
                'memb___id'      => $validate['account'],
                'memb_name'      => $validate['name'],
                'memb_guid'      => 1,
                'sno__numb'      => 7,
                'chek_code'      => 1,
                'used_time'      => 1234,
                'Bill_Section'   => 6,
                'Bill_Value'     => 3,
                'Bill_Hour'      => 6,
                'Surplus_Point'  => 6,
                'Surplus_Minute' => '2005-01-01 00:00:00.000',
                'Increase_Days'  => 0,
                'ends_days'      => 2005,
            ]);
        }
    }

    /**
     * Cria o registro principal da conta do usuário.
     *
     * @param array $validate
     * @param array $config_vip
     * @return void
     */
    private function create_user(array $validate, array $config_vip): void
    {
        user::create([
            'memb___id'           => $validate['account'],
            'memb__pwd'           => $validate['password'],
            'memb_name'           => $validate['name'],
            'sno__numb'           => '111111' . $validate['personal_id'],
            'bloc_code'           => 0,
            'ctl1_code'           => 1,
            'mail_addr'           => $validate['email'],
            'appl_days'           => '2003-01-01 00:00:00',
            'mail_chek'           => 1,
            'AccountExpireDate'   => $validate['AccountExpireDate'] ?? '1999-01-01 00:00:00',
            $config_vip['column'] => $validate[$config_vip['column']] ?? 0,
        ]);
    }
}
