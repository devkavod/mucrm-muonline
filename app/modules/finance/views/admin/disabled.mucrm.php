<?= view('panels.admin._components.title', ['title' => 'Painel Financeiro']) ?>

<div class="mt-6 space-y-4">
    <?= view('panels.admin._components.alert-message') ?>
    <?= view('finance.admin._partials.nav', ['active' => '']) ?>

    <div class="bg-white border border-zinc-200 rounded-2xl p-10 text-center shadow-sm">
        <div class="mx-auto mb-4 size-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center">
            <i data-lucide="plug-zap" class="w-6 h-6"></i>
        </div>
        <h3 class="text-lg font-semibold text-zinc-900">Plugin desativado</h3>
        <p class="mt-2 text-sm text-zinc-500 max-w-md mx-auto">
            Ative o Painel Financeiro para visualizar faturamento, despesas, histórico e relatórios.
        </p>
    </div>
</div>
