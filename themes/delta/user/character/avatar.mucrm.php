
<section class="overflow-hidden rounded-xl border border-white/10 bg-[#151619] font-sans text-[#EDEAE6]">

    <div class="flex flex-wrap items-center justify-between gap-4 border-b border-white/10 bg-[#1C1D21] px-5 py-4 sm:px-6">

        <div class="min-w-0">

            <?= view('_components.web.title', ['title' => 'Alterar Avatar']) ?>

            <p class="mt-2 text-xs leading-5 text-[#969398]">
                Personalize a imagem de perfil do seu personagem.
            </p>

        </div>

        <a
            href="<?= e(to('user.character.profile', [
                'name' => $character->Name
            ])) ?>"
            class="inline-flex min-h-10 shrink-0 items-center justify-center rounded-md border border-white/10 bg-[#25262A] px-4 py-2 text-xs font-semibold text-[#C6C1BE] transition-colors hover:border-[#A68055] hover:text-[#E8C294]">

            Voltar ao Personagem

        </a>

    </div>

    <div class="p-4 sm:p-6">

        <div class="mx-auto max-w-xl space-y-4">

            <?= view('_components.web.alert-message') ?>

            <div class="overflow-hidden rounded-lg border border-white/10 bg-[#1C1D21]">

                <div class="border-b border-white/10 bg-[#25262A] px-5 py-4">

                    <h2 class="text-sm font-bold text-[#F0ECE7]">
                        Atualização de Avatar
                    </h2>

                    <p class="mt-1.5 text-xs leading-5 text-[#969398]">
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
                    class="space-y-5 p-5 sm:p-6">

                    <?= csrf() ?>

                    <div class="flex flex-col items-center border-b border-white/10 pb-5">

                        <div class="flex size-24 items-center justify-center rounded-full border border-[#71583C] bg-[#101114] p-1">

                            <img
                                src="<?= e(avatar($character->Avatar)) ?>"
                                alt="<?= e($character->Name) ?>"
                                class="size-full rounded-full object-cover" />

                        </div>

                        <h3 class="mt-3 text-sm font-bold text-[#F0ECE7]">
                            <?= e($character->Name) ?>
                        </h3>

                        <p class="mt-1 text-xs text-[#969398]">
                            Avatar atual
                        </p>

                    </div>

                    <div class="space-y-2">

                        <label
                            for="avatar_image"
                            class="block text-xs font-semibold text-[#C9C4BE]">
                            Nova imagem
                        </label>

                        <label
                            for="avatar_image"
                            class="group flex min-h-44 w-full cursor-pointer flex-col items-center justify-center overflow-hidden rounded-lg border border-dashed border-[#71583C] bg-[#202125] p-6 text-center transition-colors hover:border-[#C49B6B] hover:bg-[#29241F] focus-within:border-[#C49B6B] focus-within:ring-2 focus-within:ring-[#C49B6B]/20">

                            <input
                                type="file"
                                name="avatar_image"
                                id="avatar_image"
                                accept=".png,.jpg,.jpeg,.gif"
                                class="sr-only"
                                @change="fileName = $event.target.files?.[0]?.name ?? ''" />

                            <div
                                x-show="!fileName"
                                class="flex flex-col items-center">

                                <span class="text-sm font-bold text-[#E8C294]">
                                    Clique para selecionar uma imagem
                                </span>

                                <span class="mt-2 text-xs leading-5 text-[#969398]">
                                    PNG, JPG ou GIF
                                </span>

                                <span class="mt-1 text-xs text-[#77767B]">
                                    Tamanho máximo: 1 MB
                                </span>

                            </div>

                            <div
                                x-show="fileName"
                                x-cloak
                                class="flex min-w-0 max-w-full flex-col items-center">

                                <span class="text-xs font-semibold uppercase tracking-wide text-[#C49B6B]">
                                    Arquivo selecionado
                                </span>

                                <span
                                    class="mt-3 max-w-full break-all text-sm font-bold text-[#F0ECE7]"
                                    x-text="fileName">
                                </span>

                                <span class="mt-2 text-xs text-[#969398]">
                                    Clique para escolher outra imagem
                                </span>

                            </div>

                        </label>

                        <?php if (error('avatar_image')): ?>

                            <p class="text-xs text-red-400">
                                <?= e(error('avatar_image')) ?>
                            </p>

                        <?php endif; ?>

                    </div>

                    <div class="border-t border-white/10 pt-5">

                        <button
                            type="submit"
                            :disabled="isSubmitting"
                            class="inline-flex min-h-11 w-full cursor-pointer items-center justify-center rounded-md border border-[#C39B6B] bg-[#BD9564] px-6 py-3 text-sm font-bold text-[#171411] transition-colors hover:border-[#E0B986] hover:bg-[#D4AE7D] disabled:cursor-not-allowed disabled:opacity-60">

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

            <p class="text-center text-xs leading-5 text-[#77767B]">
                A nova imagem será aplicada ao personagem após a confirmação.
            </p>

        </div>

    </div>

</section>
