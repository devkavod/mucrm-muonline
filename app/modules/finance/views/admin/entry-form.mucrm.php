<?php
$isEdit   = $entry !== null;
$isIncome = $type === 'income';
$titlePage = $isEdit ? 'Editar lançamento' : ($isIncome ? 'Nova entrada' : 'Nova despesa');
$action = $isEdit
    ? to('admin.finance.entries.update', ['entry' => $entry->id])
    : to('admin.finance.entries.store');

$statusValue = old('status', $entry->status ?? ($isIncome ? 'paid' : 'pending'));
$paidAtValue = old('paid_at', $entry && $entry->paid_at ? date('Y-m-d\TH:i', strtotime((string) $entry->paid_at)) : '');
$dueValue    = old('due_date', $entry && $entry->due_date ? date('Y-m-d', strtotime((string) $entry->due_date)) : '');
$recurrence  = old('recurrence', $entry->recurrence ?? 'none');
$receiptIsPdf = $isEdit && $entry->receipt && str_ends_with(strtolower((string) $entry->receipt), '.pdf');
$backRoute = $isIncome ? 'admin.finance.revenues' : 'admin.finance.expenses';
?>

<?= view('panels.admin._components.title', ['title' => $titlePage]) ?>

<div
    class="relative mt-6 max-w-3xl space-y-4"
    x-data="{
        receiptOpen: false,
        openReceipt() { this.receiptOpen = true; this.$nextTick(() => { if (window.lucide) lucide.createIcons(); }); },
        closeReceipt() { this.receiptOpen = false; }
    }"
    @keydown.escape.window="closeReceipt()">
    <?= view('panels.admin._components.button-action', ['route' => $backRoute, 'label' => 'Voltar', 'icon' => 'arrow-left']) ?>
    <?= view('panels.admin._components.alert-message') ?>

    <form action="<?= e($action) ?>" method="POST" enctype="multipart/form-data" class="bg-[#0A0A0A] border border-[#222222] rounded-lg p-4 shadow-sm space-y-1">
        <?= csrf() ?>
        <?php if ($isEdit): ?>
            <?= method('PUT') ?>
        <?php endif; ?>

        <input type="hidden" name="type" value="<?= e($type) ?>" />

        <div class="mb-5 rounded-lg border border-[#222222] bg-[#111111] px-4 py-3 flex items-center gap-3">
            <div class="size-9 rounded-lg flex items-center justify-center <?= $isIncome ? 'bg-emerald-950/40 text-emerald-300' : 'bg-rose-100 text-rose-300' ?>">
                <i data-lucide="<?= $isIncome ? 'plus-circle' : 'minus-circle' ?>" class="w-4 h-4"></i>
            </div>
            <div>
                <p class="text-sm font-semibold text-[#FAFAFA]"><?= $isIncome ? 'Entrada manual' : 'Despesa / conta a pagar' ?></p>
                <p class="text-xs text-[#A1A1A1]">
                    <?= $isIncome
                        ? 'Pagamento recebido fora do Mercado Pago (PIX, transferência, etc).'
                        : 'Despesas operacionais com vencimento, comprovante e recorrência opcional.' ?>
                </p>
            </div>
        </div>

        <?= view('panels.admin._components.input', [
            'label'       => 'Título',
            'model'       => 'title',
            'placeholder' => $isIncome ? 'Ex: PIX do jogador João' : 'Ex: Hospedagem VPS março',
            'value'       => $entry->title ?? '',
        ]) ?>

        <div class="mb-5">
            <label for="description" class="block text-[#A1A1A1] text-xs font-medium tracking-wider mb-2">Observações</label>
            <textarea name="description" id="description" rows="3" placeholder="Detalhes opcionais"
                class="w-full bg-[#111111] border border-[#333333] rounded py-2.5 px-4 text-sm outline-none focus:ring-1 focus:ring-zinc-200 resize-none"><?= e(old('description', $entry->description ?? '')) ?></textarea>
            <span class="text-xs text-red-500"><?= e(error('description')) ?></span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <?= view('panels.admin._components.select', [
                'label'       => 'Categoria',
                'model'       => 'category',
                'options'     => $categories,
                'placeholder' => 'Selecione',
                'value'       => $entry->category ?? '',
            ]) ?>

            <div class="mb-5">
                <label for="amount" class="block text-[#A1A1A1] text-xs font-medium tracking-wider mb-2">Valor (R$)</label>
                <input type="number" name="amount" id="amount" step="0.01" min="0.01"
                    value="<?= e(old('amount', $entry->amount ?? '')) ?>"
                    placeholder="0.00"
                    class="w-full bg-[#111111] border border-[#333333] rounded py-2.5 px-4 text-sm outline-none focus:ring-1 focus:ring-zinc-200" />
                <span class="text-xs text-red-500"><?= e(error('amount')) ?></span>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <?= view('panels.admin._components.select', [
                'label'       => 'Forma de pagamento',
                'model'       => 'payment_method',
                'options'     => $paymentMethods,
                'placeholder' => 'Selecione',
                'value'       => $entry->payment_method ?? '',
            ]) ?>

            <?= view('panels.admin._components.input', [
                'label'       => 'Referência / protocolo',
                'model'       => 'reference',
                'placeholder' => 'Opcional',
                'value'       => $entry->reference ?? '',
            ]) ?>
        </div>

        <?php if (!$isIncome): ?>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <?= view('panels.admin._components.select', [
                'label'       => 'Status',
                'model'       => 'status',
                'options'     => ['pending' => 'Pendente (a pagar)', 'paid' => 'Já pago'],
                'placeholder' => 'Selecione',
                'value'       => $statusValue,
            ]) ?>

            <div class="mb-5">
                <label for="due_date" class="block text-[#A1A1A1] text-xs font-medium tracking-wider mb-2">Vencimento</label>
                <input type="date" name="due_date" id="due_date" value="<?= e($dueValue) ?>"
                    class="w-full bg-[#111111] border border-[#333333] rounded py-2.5 px-4 text-sm outline-none focus:ring-1 focus:ring-zinc-200" />
                <span class="text-xs text-red-500"><?= e(error('due_date')) ?></span>
            </div>
        </div>

        <?php if (!$isEdit || $entry->is_template): ?>
        <?= view('panels.admin._components.select', [
            'label'       => 'Recorrência',
            'model'       => 'recurrence',
            'options'     => $recurrenceOptions,
            'placeholder' => 'Selecione',
            'value'       => $recurrence,
        ]) ?>
        <p class="text-[11px] text-[#737373] -mt-3 mb-5">Mensal/anual cria um template e gera lançamentos automaticamente.</p>
        <?php else: ?>
            <input type="hidden" name="recurrence" value="none" />
        <?php endif; ?>
        <?php else: ?>
            <input type="hidden" name="status" value="paid" />
            <input type="hidden" name="recurrence" value="none" />
        <?php endif; ?>

        <div class="mb-5">
            <label for="paid_at" class="block text-[#A1A1A1] text-xs font-medium tracking-wider mb-2">
                <?= $isIncome ? 'Data do recebimento' : 'Data do pagamento (se já pago)' ?>
            </label>
            <input type="datetime-local" name="paid_at" id="paid_at" value="<?= e($paidAtValue) ?>"
                class="w-full bg-[#111111] border border-[#333333] rounded py-2.5 px-4 text-sm outline-none focus:ring-1 focus:ring-zinc-200" />
            <span class="text-xs text-red-500"><?= e(error('paid_at')) ?></span>
        </div>

        <div class="mb-5">
            <label for="receipt" class="block text-[#A1A1A1] text-xs font-medium tracking-wider mb-2">Comprovante (opcional)</label>
            <input type="file" name="receipt" id="receipt" accept=".jpg,.jpeg,.png,.webp,.pdf,image/*,application/pdf"
                class="w-full bg-[#111111] border border-[#333333] rounded py-2.5 px-4 text-sm outline-none file:mr-3 file:py-1 file:px-3 file:rounded file:border-0 file:bg-zinc-900 file:text-white file:text-xs" />
            <p class="text-[11px] text-[#737373] mt-1.5">JPG, PNG, WEBP ou PDF — até 5MB</p>
            <?php if ($isEdit && $entry->receipt): ?>
                <p class="text-xs text-[#A1A1A1] mt-2">
                    Atual:
                    <button type="button" @click="openReceipt()" class="text-sky-600 hover:underline font-medium inline-flex items-center gap-1">
                        <i data-lucide="eye" class="w-3.5 h-3.5"></i>
                        ver comprovante
                    </button>
                </p>
            <?php endif; ?>
            <span class="text-xs text-red-500"><?= e(error('receipt')) ?></span>
        </div>

        <div class="pt-2">
            <?= view('panels.admin._components.button-submit', [
                'title' => $isEdit ? 'Salvar alterações' : ($isIncome ? 'Registrar entrada' : 'Registrar despesa'),
            ]) ?>
        </div>
    </form>

    <?php if ($isEdit && $entry->receipt): ?>
    <div x-show="receiptOpen" x-cloak class="fixed inset-0 z-[999] overflow-y-auto" style="display: none">
        <div x-show="receiptOpen" x-transition.opacity class="fixed inset-0 bg-zinc-900/50 backdrop-blur-sm" @click="closeReceipt()"></div>
        <div class="flex items-center justify-center min-h-screen p-4 sm:p-4">
            <div x-show="receiptOpen" x-transition.scale @click.away="closeReceipt()" class="relative bg-[#0A0A0A] border border-[#222222] w-full max-w-3xl rounded-lg shadow-2xl overflow-hidden">
                <div class="flex items-center justify-between gap-3 px-5 py-4 border-b border-[#222222] bg-[#111111]/80">
                    <div class="min-w-0">
                        <p class="text-[10px] font-bold uppercase tracking-widest text-[#737373]">Comprovante</p>
                        <h3 class="text-sm font-semibold text-[#FAFAFA] truncate"><?= e($entry->title) ?></h3>
                    </div>
                    <button type="button" @click="closeReceipt()" class="size-8 inline-flex items-center justify-center rounded-lg bg-[#0A0A0A] border border-[#222222] text-[#A1A1A1]">
                        <i data-lucide="x" class="w-4 h-4"></i>
                    </button>
                </div>
                <div class="bg-[#171717] p-4 sm:p-4 max-h-[75vh] overflow-auto">
                    <?php if ($receiptIsPdf): ?>
                        <iframe src="<?= e($entry->receipt_url()) ?>" title="Comprovante PDF" class="w-full h-[68vh] rounded-lg border border-[#222222] bg-[#0A0A0A]"></iframe>
                    <?php else: ?>
                        <img src="<?= e($entry->receipt_url()) ?>" alt="<?= e($entry->title) ?>" class="max-w-full max-h-[68vh] mx-auto rounded-lg shadow-lg border border-[#222222] object-contain bg-[#0A0A0A]" />
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>
