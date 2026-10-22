
<section class="min-w-0 border border-[#3C3C39] bg-[#252424] p-3 text-[#C5C6BE] sm:p-4">

    <div class="flex flex-wrap items-center justify-between gap-3 border border-[#3A3A3A] bg-[#101010] px-4 py-3">

        <div class="min-w-0">

            <?= view('_components.web.title', ['title' => 'Alterar Avatar']) ?>

            <p class="mt-2 text-xs leading-5 text-[#9D9D9D]">
                Personalize a imagem de perfil do seu personagem.
            </p>

        </div>

        <a
            href="<?= e(to('user.character.profile', [
                'name' => $character->Name
            ])) ?>"
            class="inline-flex min-h-10 shrink-0 items-center justify-center border border-[#3C3C39] bg-[#252424] px-4 py-2 text-xs font-semibold text-[#C5C6BE] transition-colors hover:border-[#0D74BC] hover:bg-[#092F4A] hover:text-white">

            Voltar ao Personagem

        </a>

    </div>

    <div class="mt-3">

        <div class="mx-auto max-w-xl space-y-3">

            <?= view('_components.web.alert-message') ?>

            <div class="border border-[#3C3C39] bg-[#171717]">

                <div class="border-b border-[#3C3C39] bg-[#101010] px-4 py-3">

                    <h2 class="text-xs font-bold uppercase tracking-wide text-[#BAD8ED]">
                        Atualização de Avatar
                    </h2>

                    <p class="mt-2 text-xs leading-5 text-[#9D9D9D]">
                        Selecione uma nova imagem para utilizar no perfil do personagem.
                    </p>

                </div>

                <form
                    action="<?= e(to('user.character.profile.avatar.update', [
                        'name' => $character->Name
                    ])) ?>"
                    method="POST"
                    enctype="multipart/form-data"
                    x-data="{ fileName: '', isSubmitting: false }"
                    @submit="isSubmitting = true"
                    class="space-y-4 p-4 sm:p-5">

                    <?= csrf() ?>

                    <div class="flex flex-col items-center border-b border-[#3C3C39] pb-5">

                        <div class="flex size-24 items-center justify-center border border-[#244B65] bg-[#101010] p-1">

                            <div class="flex size-full items-center justify-center overflow-hidden bg-[#201F1F]">

                                <img
                                    src="<?= e(avatar($character->Avatar)) ?>"
                                    alt="<?= e($character->Name) ?>"
                                    class="size-full object-cover" />

                            </div>

                        </div>

                        <h3 class="mt-3 break-words text-sm font-bold text-white">
                            <?= e($character->Name) ?>
                        </h3>

                        <p class="mt-1 text-xs text-[#9D9D9D]">
                            Avatar atual
                        </p>

                    </div>

                    <div class="min-w-0 space-y-2">

                        <label
                            for="avatar_image"
                            class="block text-xs font-semibold text-[#C5C6BE]">
                            Nova imagem
                        </label>

                        <label
                            for="avatar_image"
                            class="group flex min-h-44 w-full cursor-pointer flex-col items-center justify-center border border-dashed border-[#3C3C39] bg-[#201F1F] p-5 text-center transition-colors hover:border-[#0D74BC] hover:bg-[#092F4A]/30 focus-within:border-[#0D74BC] focus-within:ring-1 focus-within:ring-[#0D74BC] sm:p-6">

                            <input
                                type="file"
                                name="avatar_image"
                                id="avatar_image"
                                accept=".png,.jpg,.jpeg,.gif"
                                class="sr-only"
                                @change="fileName = $event.target.files?.[0]?.name ?? ''" />

                            <div
                                x-show="!fileName"
                                class="flex min-w-0 flex-col items-center">

                                <span class="text-sm font-bold text-[#BAD8ED] transition-colors group-hover:text-white">
                                    Clique para selecionar uma imagem
                                </span>

                                <span class="mt-2 text-xs leading-5 text-[#9D9D9D]">
                                    PNG, JPG ou GIF
                                </span>

                                <span class="mt-1 text-xs text-[#858585]">
                                    Tamanho máximo: 1 MB
                                </span>

                            </div>

                            <div
                                x-show="fileName"
                                x-cloak
                                class="flex min-w-0 max-w-full flex-col items-center">

                                <span class="text-xs font-semibold uppercase tracking-wide text-[#BAD8ED]">
                                    Arquivo selecionado
                                </span>

                                <span
                                    class="mt-3 max-w-full break-all text-sm font-bold text-white"
                                    x-text="fileName">
                                </span>

                                <span class="mt-2 text-xs text-[#9D9D9D]">
                                    Clique para escolher outra imagem
                                </span>

                            </div>

                        </label>

                        <?php if (error('avatar_image')): ?>

                            <p class="text-xs text-[#F65151]">
                                <?= e(error('avatar_image')) ?>
                            </p>

                        <?php endif; ?>

                    </div>

                    <div class="border-t border-[#3C3C39] pt-4">

                        <button
                            type="submit"
                            :disabled="isSubmitting"
                            class="inline-flex min-h-11 w-full cursor-pointer items-center justify-center bg-[#044573] px-6 py-3 text-sm font-bold uppercase text-white transition-colors hover:bg-[#1167A4] disabled:cursor-not-allowed disabled:opacity-60">

                            <span x-show="!isSubmitting">
                                Confirmar Alteração
                            </span>

                            <span x-show="isSubmitting" x-cloak>
                                Processando...
                            </span>

                        </button>

                    </div>

                </form>

            </div>

            <p class="px-2 text-center text-xs leading-5 text-[#858585]">
                A nova imagem será aplicada ao personagem após a confirmação.
            </p>

        </div>

    </div>

</section>
