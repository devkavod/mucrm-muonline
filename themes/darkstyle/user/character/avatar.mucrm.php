
<section class="min-w-0 border border-[#1a1a1a] bg-[#0d0d0d] p-3 text-[#D4D4D4] sm:p-4">

    <div class="flex flex-wrap items-center justify-between gap-3 border border-[#1a1a1a] bg-[#101010] px-4 py-3">

        <div class="min-w-0">

            <?= view('_components.web.title', ['title' => 'Alterar Avatar']) ?>

            <p class="mt-2 text-xs leading-5 text-[#9A9A9A]">
                Personalize a imagem de perfil do seu personagem.
            </p>

        </div>

        <a href="<?= e(to('user.character.profile', [
                'name' => $character->Name
            ])) ?>" class="ds-back">&laquo; Voltar ao Personagem</a>

    </div>

    <div class="mt-3">

        <div class="mx-auto max-w-xl space-y-3">

            <?= view('_components.web.alert-message') ?>

            <div class="border border-[#1a1a1a] bg-[#0d0d0d]">

                <div class="border-b border-[#1a1a1a] bg-[#101010] px-4 py-3">

                    <h2 class="text-xs font-bold uppercase tracking-wide text-[#FFFFFF]">
                        Atualização de Avatar
                    </h2>

                    <p class="mt-2 text-xs leading-5 text-[#9A9A9A]">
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

                    <div class="flex flex-col items-center border-b border-[#1a1a1a] pb-5">

                        <div class="flex size-24 items-center justify-center border border-[#444444] bg-[#101010] p-1">

                            <div class="flex size-full items-center justify-center overflow-hidden bg-[#121212]">

                                <img
                                    src="<?= e(avatar($character->Avatar)) ?>"
                                    alt="<?= e($character->Name) ?>"
                                    class="size-full object-cover" />

                            </div>

                        </div>

                        <h3 class="mt-3 break-words text-sm font-bold text-[#EFEFEF]">
                            <?= e($character->Name) ?>
                        </h3>

                        <p class="mt-1 text-xs text-[#9A9A9A]">
                            Avatar atual
                        </p>

                    </div>

                    <div class="min-w-0 space-y-2">

                        <label
                            for="avatar_image"
                            class="block text-xs font-semibold text-[#D4D4D4]">
                            Nova imagem
                        </label>

                        <label
                            for="avatar_image"
                            class="group flex min-h-44 w-full cursor-pointer flex-col items-center justify-center border border-dashed border-[#1a1a1a] bg-[#121212] p-5 text-center transition-colors hover:border-[#444444] hover:bg-[#111111]/30 focus-within:border-[#444444] focus-within:ring-1 focus-within:ring-[#666666] sm:p-6">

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

                                <span class="text-sm font-bold text-[#FFFFFF] transition-colors group-hover:text-[#EFEFEF]">
                                    Clique para selecionar uma imagem
                                </span>

                                <span class="mt-2 text-xs leading-5 text-[#9A9A9A]">
                                    PNG, JPG ou GIF
                                </span>

                                <span class="mt-1 text-xs text-[#8F8F8F]">
                                    Tamanho máximo: 1 MB
                                </span>

                            </div>

                            <div
                                x-show="fileName"
                                x-cloak
                                class="flex min-w-0 max-w-full flex-col items-center">

                                <span class="text-xs font-semibold uppercase tracking-wide text-[#FFFFFF]">
                                    Arquivo selecionado
                                </span>

                                <span
                                    class="mt-3 max-w-full break-all text-sm font-bold text-[#EFEFEF]"
                                    x-text="fileName">
                                </span>

                                <span class="mt-2 text-xs text-[#9A9A9A]">
                                    Clique para escolher outra imagem
                                </span>

                            </div>

                        </label>

                        <?php if (error('avatar_image')): ?>

                            <p class="text-xs text-[#FF6B6B]">
                                <?= e(error('avatar_image')) ?>
                            </p>

                        <?php endif; ?>

                    </div>

                    <div class="border-t border-[#1a1a1a] pt-4">

                        <button
                            type="submit"
                            :disabled="isSubmitting"
                            class="inline-flex min-h-11 w-full cursor-pointer items-center justify-center bg-[#FF6600] px-6 py-3 text-sm font-bold uppercase text-[#0D0D0D] transition-colors hover:bg-[#FF6600] disabled:cursor-not-allowed disabled:opacity-60">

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

            <p class="px-2 text-center text-xs leading-5 text-[#8F8F8F]">
                A nova imagem será aplicada ao personagem após a confirmação.
            </p>

        </div>

    </div>

</section>
