
<?php
$taxes = [
    'excellent' => (int) ($subCategory->tax_excellent ?? 0),
    'luck' => (int) ($subCategory->tax_luck ?? 0),
    'skill' => (int) ($subCategory->tax_skill ?? 0),
    'level' => (int) ($subCategory->tax_level ?? 0),
];

$basePrice = (int) $item->price;
?>

<section
    x-data="{
        isLoading: false,
        ...shopItem(
            <?= e((int) $subCategory->excellent_count) ?>,
            <?= e($basePrice) ?>,
            <?= e(json_encode($taxes)) ?>,
            <?= e((int) $category->repeat_socket) ?>
        ),
        ancient_1: false,
        ancient_2: false,
        currentLevel: 0
    }"
    @update-price="handleUpdate($event.detail)"
    class="overflow-hidden rounded-xl border border-white/10 bg-[#151619] font-sans text-[#EDEAE6]">

    <div class="flex flex-wrap items-center justify-between gap-4 border-b border-white/10 bg-[#1C1D21] px-5 py-4 sm:px-6">

        <div class="min-w-0">

            <?= view('_components.web.title', [
                'title' => "Shopping / {$subCategory->name} / {$item->proto->name}"
            ]) ?>

            <p class="mt-2 text-xs leading-5 text-[#969398]">
                Personalize os atributos do equipamento antes de finalizar sua compra.
            </p>

        </div>

        <a
            href="<?= e(to('shoppings.category.subcategory', [
                'category' => $category->slug,
                'subcategory' => $subCategory->slug
            ])) ?>"
            class="inline-flex min-h-10 shrink-0 items-center justify-center rounded-md border border-white/10 bg-[#25262A] px-4 py-2 text-xs font-semibold text-[#C6C1BE] transition-colors hover:border-[#A68055] hover:text-white">

            Voltar ao Shopping

        </a>

    </div>

    <div class="space-y-4 p-4 sm:p-5">

        <?php foreach (validation_errors() as $error): ?>

            <div class="rounded-md border border-red-500/30 bg-red-500/10 px-4 py-3 text-sm text-red-300">
                <?= e($error) ?>
            </div>

        <?php endforeach; ?>

        <?= view('_components.web.alert-message') ?>

        <form
            action="<?= e(to('buy.item', [
                'category' => $category->slug,
                'subcategory' => $subCategory->slug,
                'item' => $item->id
            ])) ?>"
            method="POST"
            @submit="isLoading = true"
            class="grid grid-cols-1 items-start gap-4 lg:grid-cols-12 lg:gap-5">

            <?= csrf() ?>

            <div class="space-y-3 lg:sticky lg:top-24 lg:col-span-5 xl:col-span-4">

                <div class="overflow-hidden rounded-lg border border-white/10 bg-[#1C1D21]">

                    <div class="border-b border-white/10 bg-[#222327] px-4 py-3.5">

                        <p class="text-xs font-bold uppercase tracking-wide text-[#C49B6B]">
                            Equipamento selecionado
                        </p>

                    </div>

                    <div class="p-4">

                        <div class="flex min-h-48 items-center justify-center rounded-lg border border-white/10 bg-[#101114] p-6">

                            <img
                                src="<?= e(item_image($item->proto->image)) ?>"
                                alt="<?= e($item->proto->name) ?>"
                                class="max-h-40 max-w-full object-contain" />

                        </div>

                        <div class="mt-4 text-center">

                            <h2 class="break-words text-base font-bold leading-6 text-[#F0ECE7]">
                                <?= e($item->proto->name) ?>
                            </h2>

                            <p class="mt-2 text-xs font-medium text-[#969398]">
                                <?= e($subCategory->name) ?>
                            </p>

                        </div>

                    </div>

                </div>

                <div class="overflow-hidden rounded-lg border border-[#71583C] bg-[#1C1D21]">

                    <div class="border-b border-white/10 bg-[#252321] px-4 py-3.5">

                        <h3 class="text-xs font-bold uppercase tracking-wide text-[#C49B6B]">
                            Resumo da compra
                        </h3>

                    </div>

                    <div class="p-4">

                        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-white/10 pb-4">

                            <span class="text-xs font-medium text-[#A7A0A0]">
                                Preço base
                            </span>

                            <div class="text-right">

                                <span class="text-sm font-bold tabular-nums text-[#D7D1CA]">
                                    <?= e(number_format($basePrice, 0, ',', '.')) ?>
                                </span>

                                <span class="ml-1 text-xs font-medium text-[#969398]">
                                    <?= e($coin['name']) ?>
                                </span>

                            </div>

                        </div>

                        <div class="py-5 text-center">

                            <p class="text-xs font-semibold uppercase tracking-wide text-[#A7A0A0]">
                                Valor total
                            </p>

                            <p
                                class="mt-3 break-words text-3xl font-bold tabular-nums tracking-tight text-[#E8C294]"
                                x-text="totalPrice">
                                <?= e($basePrice) ?>
                            </p>

                            <p class="mt-1 text-xs font-semibold text-[#B9A48A]">
                                <?= e($coin['name']) ?>
                            </p>

                        </div>

                        <button
                            type="submit"
                            :disabled="isLoading"
                            class="inline-flex min-h-12 w-full cursor-pointer items-center justify-center rounded-md border border-[#C39B6B] bg-[#BD9564] px-6 py-3 text-sm font-bold text-[#171411] transition-colors hover:border-[#E0B986] hover:bg-[#D4AE7D] disabled:cursor-not-allowed disabled:opacity-60">

                            <span x-show="!isLoading">
                                Confirmar compra
                            </span>

                            <span x-show="isLoading" x-cloak>
                                Processando...
                            </span>

                        </button>

                        <p class="mt-3 text-center text-xs leading-5 text-[#969398]">
                            Confira todas as opções selecionadas antes de finalizar.
                        </p>

                    </div>

                </div>

            </div>

            <div class="min-w-0 space-y-4 lg:col-span-7 xl:col-span-8">

                <div class="overflow-hidden rounded-lg border border-white/10 bg-[#1C1D21]">

                    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-white/10 bg-[#222327] px-4 py-4 sm:px-5">

                        <div>

                            <h2 class="text-sm font-bold text-[#F0ECE7]">
                                Personalização do Item
                            </h2>

                            <p class="mt-1.5 text-xs leading-5 text-[#969398]">
                                Configure os atributos disponíveis para este equipamento.
                            </p>

                        </div>

                        <div class="rounded-md border border-[#71583C] bg-[#29241F] px-3 py-2">

                            <span class="text-xs font-medium text-[#B9A48A]">
                                Excellent
                            </span>

                            <span class="ml-2 text-xs font-bold tabular-nums text-[#E8C294]"
                                x-text="selectedCount">
                                0
                            </span>

                            <span class="mx-1 text-xs text-[#8B8177]">
                                /
                            </span>

                            <span
                                class="text-xs font-bold tabular-nums text-[#E8C294]"
                                x-text="maxExcelents">
                                <?= e((int) $subCategory->excellent_count) ?>
                            </span>

                        </div>

                    </div>

                    <div class="p-4 sm:p-5">

                        <?php if ($subCategory->level > 0): ?>

                            <div class="mb-4 rounded-lg border border-white/10 bg-[#1C1D21] p-4">

                                <div class="mb-4 border-b border-white/10 pb-3">

                                    <h3 class="text-xs font-bold uppercase tracking-wide text-[#C49B6B]">
                                        Level do Item
                                    </h3>

                                    <p class="mt-1 text-xs leading-5 text-[#969398]">
                                        Escolha o nível desejado para seu equipamento.
                                    </p>

                                </div>

                                <div>

                                    <label
                                        for="level"
                                        class="mb-2 block text-xs font-semibold text-[#C9C4BE]">
                                        Selecionar Level
                                    </label>

                                    <select
                                        name="level"
                                        id="level"
                                        @change="changeLevel($event)"
                                        class="h-11 w-full cursor-pointer rounded-md border border-white/10 bg-[#25262A] px-3 text-sm text-[#DDD8D3] outline-none transition-colors hover:border-[#806348] focus:border-[#C49B6B]">

                                        <?php for ($level = 0; $level <= $subCategory->level; $level++): ?>

                                            <option
                                                value="<?= e($level) ?>"
                                                class="bg-[#25262A] text-[#DDD8D3]">
                                                +<?= e($level) ?>
                                            </option>

                                        <?php endfor; ?>

                                    </select>

                                </div>

                            </div>

                        <?php endif; ?>

                        <?= view('shop.partials.excellents', [
                            'item' => $item,
                            'subCategory' => $subCategory,
                            'itemOptions' => $itemOptions
                        ]) ?>

                        <?php if ($category->ancient_active && !empty($itemOptions['can_ancient'])): ?>

                            <?= view('shop.partials.ancient', [
                                'category' => $category,
                                'itemOptions' => $itemOptions
                            ]) ?>

                        <?php endif; ?>

                        <?php if ($category->use_380_active && !empty($itemOptions['can_380'])): ?>

                            <?= view('shop.partials.item380') ?>

                        <?php endif; ?>

                        <?php if ($category->harmony_active && !empty($itemOptions['can_harmony'])): ?>

                            <?= view('shop.partials.harmony', [
                                'item' => $item,
                                'itemOptions' => $itemOptions
                            ]) ?>

                        <?php endif; ?>

                        <?php if ($category->socket_active && !empty($itemOptions['can_socket'])): ?>

                            <?= view('shop.partials.socket', [
                                'item' => $item,
                                'category' => $category,
                                'itemOptions' => $itemOptions
                            ]) ?>

                        <?php endif; ?>

                        <?php if ($category->elemental_active): ?>
                        <?php endif; ?>

                    </div>

                </div>

                <div class="rounded-lg border border-white/10 bg-[#1C1D21] px-4 py-4 sm:px-5">

                    <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">

                        <div>

                            <h3 class="text-xs font-bold text-[#D8BB97]">
                                Configuração do equipamento
                            </h3>

                            <p class="mt-1.5 text-xs leading-5 text-[#969398]">
                                O preço é atualizado conforme os adicionais selecionados.
                            </p>

                        </div>

                        <div class="flex items-baseline gap-2 sm:justify-end">

                            <span class="text-xl font-bold tabular-nums text-[#E8C294]"
                                x-text="totalPrice">
                                <?= e($basePrice) ?>
                            </span>

                            <span class="text-xs font-semibold text-[#B9A48A]">
                                <?= e($coin['name']) ?>
                            </span>

                        </div>

                    </div>

                </div>

            </div>

        </form>

    </div>

</section>
