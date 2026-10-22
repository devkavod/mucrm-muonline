
<section class="overflow-hidden rounded-xl border border-white/10 bg-[#151619] font-sans text-[#EDEAE6]">

    <div class="border-b border-white/10 bg-[#1C1D21] px-5 py-5 sm:px-6">

        <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">

            <div class="min-w-0 flex-1">

                <?= view('_components.web.title', ['title' => $post->title]) ?>

                <div class="mt-4 flex flex-wrap items-center gap-x-3 gap-y-2 text-xs text-[#969398]">

                    <span>
                        Publicado por
                        <strong class="font-semibold text-[#D9B68A]">
                            <?= e(config('app.server.name')) ?>
                        </strong>
                    </span>

                    <span class="text-[#5C5D62]">
                        /
                    </span>

                    <span class="font-medium text-[#B5AFAB]">
                        <?= e($post->created_at->format('d/m/Y H:i')) ?>
                    </span>

                </div>

            </div>

            <a href="<?= e(to('posts.all')) ?>"
                class="inline-flex min-h-10 shrink-0 items-center justify-center rounded-md border border-white/10 bg-[#25262A] px-4 py-2 text-xs font-semibold text-[#C6C1BE] transition-colors hover:border-[#A68055] hover:text-white">
                Voltar aos posts
            </a>

        </div>

    </div>

    <?php if ($post->image): ?>

        <div class="border-b border-white/10 bg-[#111215] p-3 sm:p-5">

            <div class="overflow-hidden rounded-lg border border-white/10">

                <img src="<?= e(src('platform/posts/' . $post->image)) ?>"
                    alt="<?= e($post->title) ?>"
                    class="h-64 w-full object-cover sm:h-80 lg:h-96" />

            </div>

        </div>

    <?php endif; ?>

    <article class="border-b border-white/10 px-5 py-7 sm:px-7 sm:py-9">

        <div class="prose prose-invert prose-zinc max-w-none break-words text-sm leading-7 text-[#C6C1BD] sm:text-base sm:leading-8
            prose-headings:font-bold prose-headings:tracking-tight prose-headings:text-[#F0ECE7]
            prose-h1:text-2xl prose-h2:text-xl prose-h3:text-lg
            prose-p:text-[#C6C1BD]
            prose-strong:text-[#EDE8E0]
            prose-a:font-semibold prose-a:text-[#D9B68A] hover:prose-a:text-[#EAC99F]
            prose-li:text-[#C6C1BD]
            prose-blockquote:border-[#C49B6B] prose-blockquote:text-[#BAB3AD]
            prose-hr:border-white/10
            prose-img:rounded-lg
            prose-code:text-[#E8C294]
            prose-pre:border prose-pre:border-white/10 prose-pre:bg-[#101114]
            prose-th:text-[#E9DDD0]
            prose-td:border-white/10">

            <?= $post->content ?>

        </div>

    </article>

    <div class="border-b border-white/10 bg-[#1C1D21] px-5 py-4 sm:px-6">

        <div class="flex flex-wrap items-center justify-between gap-3">

            <div>

                <?= view('_components.web.title', ['title' => 'Comentários']) ?>

                <p class="mt-2 text-xs leading-5 text-[#969398]">
                    Acompanhe a conversa sobre esta publicação.
                </p>

            </div>

            <?php if ($post->active_comment): ?>

                <span class="rounded-md border border-[#71583C] bg-[#29241F] px-3 py-2 text-xs font-semibold text-[#D6AF80]">
                    Comentários abertos
                </span>

            <?php else: ?>

                <span class="rounded-md border border-white/10 bg-[#25262A] px-3 py-2 text-xs font-semibold text-[#969398]">
                    Comentários encerrados
                </span>

            <?php endif; ?>

        </div>

    </div>

    <div class="space-y-3 p-4 sm:p-6">

        <?php if (count($comments ?? []) > 0): ?>

            <?php foreach ($comments as $comment): ?>

                <article class="rounded-lg border border-white/10 bg-[#1C1D21] p-4 transition-colors hover:border-[#65513B] sm:p-5">

                    <div class="mb-4 flex flex-wrap items-center justify-between gap-3 border-b border-white/10 pb-3">

                        <div class="flex min-w-0 items-center gap-3">

                            <div class="flex size-10 shrink-0 items-center justify-center rounded-full border border-[#71583C] bg-[#29241F]">

                                <span class="text-sm font-bold uppercase text-[#D9B68A]">
                                    <?= e(mb_substr($comment->user->memb_name, 0, 1)) ?>
                                </span>

                            </div>

                            <div class="min-w-0">

                                <p class="truncate text-sm font-bold text-[#EDE8E2]">
                                    <?= e($comment->user->memb_name) ?>
                                </p>

                                <p class="mt-1 text-xs text-[#918D91]">
                                    Membro da comunidade
                                </p>

                            </div>

                        </div>

                        <time class="text-xs font-medium text-[#969398]">
                            <?= e($comment->created_at->format('d/m/Y H:i')) ?>
                        </time>

                    </div>

                    <div class="whitespace-pre-wrap break-words text-sm leading-7 text-[#C6C1BD]"><?= e($comment->comment) ?></div>

                </article>

            <?php endforeach; ?>

        <?php else: ?>

            <div class="rounded-lg border border-white/10 bg-[#1C1D21] px-5 py-10 text-center">

                <h3 class="text-sm font-semibold text-[#D5D0CB]">
                    Nenhum comentário ainda
                </h3>

                <p class="mt-2 text-xs leading-5 text-[#918D91]">
                    Esta publicação ainda não recebeu comentários.
                </p>

            </div>

        <?php endif; ?>

        <?php if (isset($comments) && method_exists($comments, 'links')): ?>

            <div class="flex justify-end border-t border-white/10 pt-5">
                <?= $comments->links() ?>
            </div>

        <?php endif; ?>

    </div>

    <?php if ($post->active_comment): ?>

        <div class="border-t border-white/10 bg-[#191A1E] p-4 sm:p-6">

            <?php if (auth_check()): ?>

                <?= view('_components.web.alert-message') ?>

                <div class="overflow-hidden rounded-lg border border-white/10 bg-[#1C1D21]">

                    <div class="border-b border-white/10 bg-[#222327] px-4 py-4 sm:px-5">

                        <h3 class="text-sm font-bold text-[#F0ECE7]">
                            Deixe seu comentário
                        </h3>

                        <p class="mt-1.5 text-xs leading-5 text-[#969398]">
                            Compartilhe sua opinião sobre esta publicação.
                        </p>

                    </div>

                    <form action="<?= e(to('posts.comment', ['post' => $post->slug])) ?>"
                        method="POST"
                        class="space-y-4 p-4 sm:p-5">

                        <?= csrf() ?>

                        <div>

                            <label for="post-comment"
                                class="mb-2 block text-xs font-semibold text-[#D4D0CC]">
                                Seu comentário
                            </label>

                            <textarea name="comment"
                                id="post-comment"
                                rows="5"
                                placeholder="Escreva seu comentário..."
                                class="w-full resize-y rounded-md border border-white/10 bg-[#25262A] p-4 text-sm leading-6 text-[#F0ECE7] outline-none transition-colors placeholder:text-[#77767B] hover:border-white/20 focus:border-[#C49B6B]"><?= e(request('comment') ?? '') ?></textarea>

                            <?php if (error('comment')): ?>

                                <p class="mt-2 text-xs font-medium text-red-400">
                                    <?= e(error('comment')) ?>
                                </p>

                            <?php endif; ?>

                        </div>

                        <div class="flex flex-col gap-4 border-t border-white/10 pt-4 sm:flex-row sm:items-center sm:justify-between">

                            <p class="max-w-sm text-xs leading-5 text-[#969398]">
                                Seu comentário será enviado para a publicação.
                            </p>

                            <div class="w-full sm:w-auto [&_button]:w-full sm:[&_button]:min-w-44">

                                <?= view('_components.web.button-submit', [
                                    'title' => 'Publicar comentário'
                                ]) ?>

                            </div>

                        </div>

                    </form>

                </div>

            <?php else: ?>

                <div class="rounded-lg border border-[#71583C] bg-[#29241F] p-5 sm:p-6">

                    <h3 class="text-sm font-bold text-[#E8C294]">
                        Participe da conversa
                    </h3>

                    <p class="mt-2 text-sm leading-6 text-[#B9AFA3]">
                        Para comentar nesta publicação, você precisa estar conectado à sua conta.
                    </p>

                    <a href="<?= e(to('user.auth')) ?>"
                        class="mt-4 inline-flex min-h-10 items-center justify-center rounded-md border border-[#C39B6B] bg-[#BD9564] px-5 py-2.5 text-xs font-bold text-[#171411] transition-colors hover:bg-[#D4AE7D]">
                        Acessar minha conta
                    </a>

                </div>

            <?php endif; ?>

        </div>

    <?php else: ?>

        <div class="border-t border-white/10 bg-[#191A1E] p-4 sm:p-6">

            <div class="rounded-lg border border-white/10 bg-[#25262A] px-5 py-4 text-center">

                <p class="text-xs font-medium leading-5 text-[#A8A2A0]">
                    Os comentários estão encerrados para esta publicação.
                </p>

            </div>

        </div>

    <?php endif; ?>

</section>
