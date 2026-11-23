<?php

/**
 * Todos os direitos reservados. Licenciado pela MUCRM.
 * Em caso de dúvidas, acesse: https://mucrm.com.br/docs
 */

namespace MUCRM\modules\finance\handlers\admin;

use MUCRM\engine\support\{request, responder, uploaded_file};
use MUCRM\http\handler;
use MUCRM\modules\finance\models\finance_entry;
use MUCRM\modules\finance\support\{finance_recurrence, finance_schema};

class entry_handler extends handler
{
    protected string $layout = 'panels.admin._layouts.app';

    public function __construct()
    {
        // authorize_plugin('finance', [
        //     'title'   => 'Financeiro bloqueado',
        //     'message' => 'Este módulo não está disponível na sua instalação atual.',
        // ]);
    }

    protected array $messages = [
        'title.required'          => 'O título é obrigatório.',
        'title.max'               => 'O título deve ter no máximo 150 caracteres.',
        'amount.required'         => 'O valor é obrigatório.',
        'amount.numeric'          => 'Informe um valor numérico válido.',
        'amount.min'              => 'O valor deve ser maior que zero.',
        'category.required'       => 'Selecione uma categoria.',
        'status.required'         => 'Selecione o status.',
        'status.in'               => 'Status inválido.',
        'payment_method.required' => 'Selecione a forma de pagamento.',
        'description.max'         => 'A descrição deve ter no máximo 500 caracteres.',
        'recurrence.in'           => 'Recorrência inválida.',
    ];

    public function create_income()
    {
        return $this->form('income');
    }

    public function create_expense()
    {
        return $this->form('expense');
    }

    public function edit(finance_entry $entry)
    {
        return $this->form($entry->type, $entry);
    }

    public function store(request $req, responder $res)
    {
        $type = (string) $req->input('type', 'income');

        if (!in_array($type, ['income', 'expense'], true)) {
            return $res->error('Tipo de lançamento inválido.')->back();
        }

        $payload = $this->validate_payload($req, $type);

        if ($payload === null) {
            return;
        }

        $receipt = $this->store_receipt($res);

        if ($receipt === false) {
            return;
        }

        $recurrence = $payload['recurrence'];
        $isTemplate = in_array($recurrence, ['monthly', 'yearly'], true);
        $nextRun    = $isTemplate
            ? finance_recurrence::initial_next_run($payload['due_date'], $recurrence)
            : null;

        finance_entry::create([
            'type'           => $type,
            'title'          => $payload['title'],
            'description'    => $payload['description'],
            'category'       => $payload['category'],
            'amount'         => $payload['amount'],
            'status'         => $isTemplate && $type === 'expense' ? 'pending' : $payload['status'],
            'due_date'       => $payload['due_date'],
            'paid_at'        => $isTemplate ? null : $payload['paid_at'],
            'payment_method' => $payload['payment_method'],
            'receipt'        => $receipt,
            'reference'      => $payload['reference'],
            'recurrence'     => $isTemplate ? $recurrence : 'none',
            'recurrence_of'  => null,
            'next_run_at'    => $nextRun,
            'is_template'    => $isTemplate,
        ]);

        if ($isTemplate) {
            finance_recurrence::process_due();
        }

        $label = $type === 'income' ? 'Entrada' : 'Saída';
        $redirect = $type === 'income' ? 'admin.finance.revenues' : 'admin.finance.expenses';

        return $res->success("{$label} registrada com sucesso!")->to($redirect);
    }

    public function update(request $req, responder $res, finance_entry $entry)
    {
        $type    = $entry->type;
        $payload = $this->validate_payload($req, $type);

        if ($payload === null) {
            return;
        }

        $receipt = $entry->receipt;

        if (uploaded_file::has('receipt')) {
            $stored = $this->store_receipt($res);

            if ($stored === false) {
                return;
            }

            if ($entry->receipt) {
                uploaded_file::delete('platform/finance/' . $entry->receipt);
            }

            $receipt = $stored;
        }

        $recurrence = $payload['recurrence'];
        $isTemplate = (bool) $entry->is_template;

        if ($isTemplate) {
            $nextRun = finance_recurrence::initial_next_run(
                $payload['due_date'] ?: (string) $entry->next_run_at,
                $recurrence
            );

            $entry->update([
                'title'          => $payload['title'],
                'description'    => $payload['description'],
                'category'       => $payload['category'],
                'amount'         => $payload['amount'],
                'due_date'       => $payload['due_date'],
                'payment_method' => $payload['payment_method'],
                'receipt'        => $receipt,
                'reference'      => $payload['reference'],
                'recurrence'     => in_array($recurrence, ['monthly', 'yearly'], true) ? $recurrence : 'monthly',
                'next_run_at'    => $nextRun,
            ]);
        } else {
            $entry->update([
                'title'          => $payload['title'],
                'description'    => $payload['description'],
                'category'       => $payload['category'],
                'amount'         => $payload['amount'],
                'status'         => $payload['status'],
                'due_date'       => $payload['due_date'],
                'paid_at'        => $payload['paid_at'],
                'payment_method' => $payload['payment_method'],
                'receipt'        => $receipt,
                'reference'      => $payload['reference'],
            ]);
        }

        $redirect = $type === 'income' ? 'admin.finance.revenues' : 'admin.finance.expenses';

        return $res->success('Lançamento atualizado com sucesso!')->to($redirect);
    }

    public function mark_paid(responder $res, finance_entry $entry)
    {
        if (!$entry->is_expense()) {
            return $res->error('Apenas saídas podem ser marcadas como pagas.')->back();
        }

        if ($entry->is_template) {
            return $res->error('Templates recorrentes não podem ser marcados como pagos.')->back();
        }

        $entry->update([
            'status'  => 'paid',
            'paid_at' => date('Y-m-d H:i:s'),
        ]);

        return $res->success('Conta marcada como paga.')->back();
    }

    public function delete(responder $res, finance_entry $entry)
    {
        if ($entry->receipt) {
            uploaded_file::delete('platform/finance/' . $entry->receipt);
        }

        $type = $entry->type;
        $entry->delete();

        $redirect = $type === 'income' ? 'admin.finance.revenues' : 'admin.finance.expenses';

        return $res->success('Lançamento removido.')->to($redirect);
    }

    private function form(string $type, ?finance_entry $entry = null)
    {
        $categories = $type === 'income'
            ? finance_schema::income_categories()
            : finance_schema::expense_categories();

        return $this->view('finance.admin.entry-form', [
            'entry'            => $entry,
            'type'             => $type,
            'categories'       => $categories,
            'paymentMethods'   => finance_schema::payment_methods(),
            'recurrenceOptions' => finance_schema::recurrence_options(),
        ])->title($entry ? 'Editar lançamento' : ($type === 'income' ? 'Nova entrada' : 'Nova despesa'));
    }

    /**
     * @return array<string, mixed>|null
     */
    private function validate_payload(request $req, string $type): ?array
    {
        $categories = $type === 'income'
            ? implode(',', array_keys(finance_schema::income_categories()))
            : implode(',', array_keys(finance_schema::expense_categories()));

        $methods = implode(',', array_keys(finance_schema::payment_methods()));

        $validate = $req->check([
            'title'          => 'required|string|max:150',
            'description'    => 'nullable|string|max:500',
            'category'       => "required|in:{$categories}",
            'amount'         => 'required|numeric|min:0.01',
            'status'         => 'required|in:paid,pending',
            'due_date'       => 'nullable|string',
            'payment_method' => "required|in:{$methods}",
            'reference'      => 'nullable|string|max:100',
            'paid_at'        => 'nullable|string',
            'recurrence'     => 'nullable|in:none,monthly,yearly',
        ], $this->messages);

        if ($type === 'income') {
            $validate['status'] = 'paid';
        }

        $paidAt = null;

        if ($validate['status'] === 'paid') {
            $paidAt = !empty($validate['paid_at'])
                ? date('Y-m-d H:i:s', strtotime($validate['paid_at']))
                : date('Y-m-d H:i:s');
        }

        $dueDate = !empty($validate['due_date'])
            ? date('Y-m-d', strtotime($validate['due_date']))
            : null;

        return [
            'title'          => $validate['title'],
            'description'    => $validate['description'] ?? null,
            'category'       => $validate['category'],
            'amount'         => round((float) $validate['amount'], 2),
            'status'         => $validate['status'],
            'due_date'       => $dueDate,
            'paid_at'        => $paidAt,
            'payment_method' => $validate['payment_method'] ?? null,
            'reference'      => $validate['reference'] ?? null,
            'recurrence'     => $validate['recurrence'] ?? 'none',
        ];
    }

    /**
     * @return string|null|false
     */
    private function store_receipt(responder $res): string|null|false
    {
        if (!uploaded_file::has('receipt')) {
            return null;
        }

        try {
            $file = uploaded_file::resolve('receipt');

            if (!$file) {
                return null;
            }

            $ext = strtolower((string) $file->get_client_original_extension());

            if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'pdf'], true)) {
                $res->error('Comprovante deve ser imagem (JPG/PNG/WEBP) ou PDF.')->back();

                return false;
            }

            $fileName = md5($file->get_client_original_name() . microtime(true)) . '.' . $ext;

            if ($ext === 'pdf') {
                $file->store('platform/finance', $fileName, ['pdf'], ['application/pdf']);
            } else {
                $file->store('platform/finance', $fileName, ['jpg', 'jpeg', 'png', 'webp']);
            }

            return $fileName;
        } catch (\Throwable $e) {
            $res->error('Falha ao enviar comprovante: ' . $e->getMessage())->back();

            return false;
        }
    }
}
