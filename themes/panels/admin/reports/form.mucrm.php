<?php
$isEdit   = $entry !== null;
$isIncome = $type === 'income';
$titlePage = $isEdit ? 'Editar lançamento' : ($isIncome ? 'Nova entrada' : 'Nova saída');
$action = $isEdit
    ? to('admin.reports.entries.update', ['entry' => $entry->id])
    : to('admin.reports.entries.store');

$statusValue = old('status', $entry->status ?? ($isIncome ? 'paid' : 'pending'));
$paidAtValue = old('paid_at', $entry && $entry->paid_at ? date('Y-m-d\TH:i', strtotime((string) $entry->paid_at)) : '');
$dueValue    = old('due_date', $entry && $entry->due_date ? date('Y-m-d', strtotime((string) $entry->due_date)) : '');
?>

<?= view('panels.admin._components.title', ['title' => $titlePage]) ?>

<?php
$receiptIsPdf = $isEdit && $entry->receipt && str_ends_with(strtolower((string) $entry->receipt), '.pdf');
?>

<div
    class="relative mt-6 max-w-3xl"
    x-data="{
        receiptOpen: false,
        openReceipt() { this.receiptOpen = true; this.$nextTick(() => { if (window.lucide) lucide.createIcons(); }); },
        closeReceipt() { this.receiptOpen = false; }
    }"
    @keydown.escape.window="closeReceipt()">
    <?= view('panels.admin._components.button-action', ['route' => 'admin.reports', 'label' => 'Voltar', 'icon' => 'arrow-left']) ?>
    <?= view('panels.admin._components.alert-message') ?>

    <form action="<?= e($action) ?>" method="POST" enctype="multipart/form-data" class="mt-4 bg-white border border-zinc-200 rounded-2xl p-6 shadow-sm space-y-1">
        <?= csrf() ?>
        <?php if ($isEdit): ?>
            <?= method('PUT') ?>
        <?php endif; ?>

        <input type="hidden" name="type" value="<?= e($type) ?>" />

        <div class="mb-5 rounded-xl border border-zinc-100 bg-zinc-50 px-4 py-3 flex items-center gap-3">
            <div class="size-9 rounded-lg flex items-center justify-center <?= $isIncome ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' ?>">
                <i data-lucide="<?= $isIncome ? 'plus-circle' : 'minus-circle' ?>" class="w-4 h-4"></i>
            </div>
            <div>
                <p class="text-sm font-semibold text-zinc-900"><?= $isIncome ? 'Entrada manual' : 'Saída / conta a pagar' ?></p>
                <p class="text-xs text-zinc-500">
                    <?= $isIncome
                        ? 'Registre um pagamento recebido fora do Mercado Pago (PIX, transferência, etc).'
                        : 'Registre despesas e contas a pagar com vencimento e comprovante.' ?>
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
            <label for="description" class="block text-zinc-700 text-xs font-medium tracking-wider mb-2">Descrição</label>
            <textarea name="description" id="description" rows="3" placeholder="Detalhes opcionais"
                class="w-full bg-zinc-100 border border-zinc-300 rounded py-2.5 px-4 text-sm outline-none focus:ring-1 focus:ring-zinc-200 resize-none"><?= e(old('description', $entry->description ?? '')) ?></textarea>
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
                <label for="amount" class="block text-zinc-700 text-xs font-medium tracking-wider mb-2">Valor (R$)</label>
                <input type="number" name="amount" id="amount" step="0.01" min="0.01"
                    value="<?= e(old('amount', $entry->amount ?? '')) ?>"
                    placeholder="0.00"
                    class="w-full bg-zinc-100 border border-zinc-300 rounded py-2.5 px-4 text-sm outline-none focus:ring-1 focus:ring-zinc-200" />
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
                <label for="due_date" class="block text-zinc-700 text-xs font-medium tracking-wider mb-2">Vencimento</label>
                <input type="date" name="due_date" id="due_date" value="<?= e($dueValue) ?>"
                    class="w-full bg-zinc-100 border border-zinc-300 rounded py-2.5 px-4 text-sm outline-none focus:ring-1 focus:ring-zinc-200" />
                <span class="text-xs text-red-500"><?= e(error('due_date')) ?></span>
            </div>
        </div>
        <?php else: ?>
            <input type="hidden" name="status" value="paid" />
        <?php endif; ?>

        <div class="mb-5">
            <label for="paid_at" class="block text-zinc-700 text-xs font-medium tracking-wider mb-2">
                <?= $isIncome ? 'Data do recebimento' : 'Data do pagamento (se já pago)' ?>
            </label>
            <input type="datetime-local" name="paid_at" id="paid_at" value="<?= e($paidAtValue) ?>"
                class="w-full bg-zinc-100 border border-zinc-300 rounded py-2.5 px-4 text-sm outline-none focus:ring-1 focus:ring-zinc-200" />
            <span class="text-xs text-red-500"><?= e(error('paid_at')) ?></span>
        </div>

        <div class="mb-5">
            <label for="receipt" class="block text-zinc-700 text-xs font-medium tracking-wider mb-2">Comprovante (opcional)</label>
            <input type="file" name="receipt" id="receipt" accept=".jpg,.jpeg,.png,.webp,.pdf,image/*,application/pdf"
                class="w-full bg-zinc-100 border border-zinc-300 rounded py-2.5 px-4 text-sm outline-none file:mr-3 file:py-1 file:px-3 file:rounded file:border-0 file:bg-zinc-900 file:text-white file:text-xs" />
            <p class="text-[11px] text-zinc-400 mt-1.5">JPG, PNG, WEBP ou PDF — até 5MB</p>
            <?php if ($isEdit && $entry->receipt): ?>
                <p class="text-xs text-zinc-600 mt-2">
                    Atual:
                    <button type="button" @click="openReceipt()"
                        class="text-sky-600 hover:underline font-medium inline-flex items-center gap-1">
                        <i data-lucide="eye" class="w-3.5 h-3.5"></i>
                        ver comprovante
                    </button>
                </p>
            <?php endif; ?>
            <span class="text-xs text-red-500"><?= e(error('receipt')) ?></span>
        </div>

        <div class="pt-2">
            <?= view('panels.admin._components.button-submit', [
                'title' => $isEdit ? 'Salvar alterações' : ($isIncome ? 'Registrar entrada' : 'Registrar saída'),
            ]) ?>
        </div>
    </form>

    <?php if ($isEdit && $entry->receipt): ?>
    <div
        x-show="receiptOpen"
        x-cloak
        class="fixed inset-0 z-[999] overflow-y-auto"
        style="display: none">
        <div
            x-show="receiptOpen"
            x-transition.opacity
            class="fixed inset-0 bg-zinc-900/50 backdrop-blur-sm"
            @click="closeReceipt()"></div>

        <div class="flex items-center justify-center min-h-screen p-4 sm:p-6">
            <div
                x-show="receiptOpen"
                x-transition.scale
                @click.away="closeReceipt()"
                class="relative bg-white border border-zinc-200 w-full max-w-3xl rounded-2xl shadow-2xl overflow-hidden">

                <div class="flex items-center justify-between gap-3 px-5 py-4 border-b border-zinc-100 bg-zinc-50/80">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="size-9 rounded-xl bg-zinc-900 text-white flex items-center justify-center shrink-0">
                            <i data-lucide="<?= $receiptIsPdf ? 'file-text' : 'file-image' ?>" class="w-4 h-4"></i>
                        </div>
                        <div class="min-w-0">
                            <p class="text-[10px] font-bold uppercase tracking-widest text-zinc-400">Comprovante</p>
                            <h3 class="text-sm font-semibold text-zinc-900 truncate"><?= e($entry->title) ?></h3>
                        </div>
                    </div>
                    <div class="flex items-center gap-2 shrink-0">
                        <a href="<?= e($entry->receipt_url()) ?>" download
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium rounded-lg bg-white border border-zinc-200 text-zinc-600 hover:bg-zinc-900 hover:text-white hover:border-zinc-900 transition-colors">
                            <i data-lucide="download" class="w-3.5 h-3.5"></i>
                            Baixar
                        </a>
                        <button type="button" @click="closeReceipt()"
                            class="size-8 inline-flex items-center justify-center rounded-lg bg-white border border-zinc-200 text-zinc-500 hover:bg-zinc-900 hover:text-white hover:border-zinc-900 transition-colors">
                            <i data-lucide="x" class="w-4 h-4"></i>
                        </button>
                    </div>
                </div>

                <div class="bg-zinc-100/80 p-4 sm:p-6 max-h-[75vh] overflow-auto">
                    <?php if ($receiptIsPdf): ?>
                        <iframe src="<?= e($entry->receipt_url()) ?>" title="Comprovante PDF"
                            class="w-full h-[68vh] rounded-xl border border-zinc-200 bg-white shadow-inner"></iframe>
                    <?php else: ?>
                        <div class="flex items-center justify-center min-h-[280px]">
                            <img src="<?= e($entry->receipt_url()) ?>" alt="<?= e($entry->title) ?>"
                                class="max-w-full max-h-[68vh] rounded-xl shadow-lg border border-zinc-200 object-contain bg-white" />
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>
