
<section class="min-w-0 border border-[#1a1a1a] bg-[#0d0d0d] p-3 text-[#D4D4D4] sm:p-4">

    <div class="border border-[#1a1a1a] bg-[#101010] px-4 py-4">

        <div class="flex min-w-0 flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">

            <div class="min-w-0 flex-1">

                <?= view('_components.web.title', ['title' => $post->title]) ?>

                <div class="mt-3 flex flex-wrap items-center gap-x-3 gap-y-2 text-xs text-[#9A9A9A]">

                    <span>
                        Publicado por
                        <strong class="font-semibold text-[#FFFFFF]">
                            <?= e(config('app.server.name')) ?>
                        </strong>
                    </span>

                    <span class="text-[#555555]">
                        /
                    </span>

                    <time class="font-medium text-[#D4D4D4]">
                        <?= e($post->created_at->format('d/m/Y H:i')) ?>
                    </time>

                </div>

            </div>

            <a href="<?= e(to('posts.all')) ?>" class="ds-back">&laquo; Voltar aos posts</a>

        </div>

    </div>

    <?php if ($post->image): ?>

        <div class="mt-3 border border-[#1a1a1a] bg-[#101010] p-2 sm:p-3">

            <div class="overflow-hidden border border-[#161616]">

                <img
                    src="<?= e(src('platform/posts/' . $post->image)) ?>"
                    alt="<?= e($post->title) ?>"
                    class="h-52 w-full object-cover sm:h-72 lg:h-80" />

            </div>

        </div>

    <?php endif; ?>

    <article class="mt-3 min-w-0 border border-[#1a1a1a] bg-[#0d0d0d] p-4 sm:p-6">

        <div class="prose prose-invert prose-zinc max-w-none min-w-0 break-words text-sm leading-7 text-[#D4D4D4] sm:text-base sm:leading-8
            prose-headings:font-bold prose-headings:tracking-tight prose-headings:text-[#EFEFEF]
            prose-h1:text-2xl prose-h2:text-xl prose-h3:text-lg
            prose-p:text-[#D4D4D4]
            prose-strong:text-[#EFEFEF]
            prose-a:font-semibold prose-a:text-[#FFFFFF] hover:prose-a:text-[#FFFFFF]
            prose-li:text-[#D4D4D4]
            prose-blockquote:border-[#444444] prose-blockquote:text-[#B5B5B5]
            prose-hr:border-[#1a1a1a]
            prose-img:rounded-none prose-img:border prose-img:border-[#161616]
            prose-code:text-[#FFFFFF]
            prose-pre:max-w-full prose-pre:overflow-x-auto prose-pre:rounded-none prose-pre:border prose-pre:border-[#161616] prose-pre:bg-[#101010]
            prose-th:text-[#EFEFEF]
            prose-td:border-[#161616]">

            <?= $post->content ?>

        </div>

    </article>

    <div class="mt-4 border border-[#1a1a1a] bg-[#101010] px-4 py-3">

        <div class="min-w-0">

            <?= view('_components.web.title', ['title' => 'Comentários']) ?>

            <p class="mt-2 text-xs leading-5 text-[#9A9A9A]">
                Acompanhe a conversa sobre esta publicação.
            </p>

        </div>
        
        <div class="flex flex-wrap items-center justify-between gap-3">


            <?php if ($post->active_comment): ?>

                <span class="shrink-0 text-xs font-bold text-[#FF6600]">
                    Comentários abertos
                </span>

            <?php else: ?>

                <span class="shrink-0 border border-[#1a1a1a] bg-[#0d0d0d] px-3 py-2 text-xs font-semibold text-[#9A9A9A]">
                    Comentários encerrados
                </span>

            <?php endif; ?>

        </div>

    </div>

    <div class="mt-3 space-y-2">

        <?php if (count($comments ?? []) > 0): ?>

            <?php foreach ($comments as $comment): ?>

                <article class="min-w-0 border border-[#1a1a1a] bg-[#0d0d0d] p-3 transition-colors hover:border-[#444444] sm:p-4">

                    <div class="mb-3 flex min-w-0 flex-wrap items-center justify-between gap-3 border-b border-[#161616] pb-3">

                        <div class="flex min-w-0 items-center gap-3">

                            <div class="flex size-10 shrink-0 items-center justify-center border border-[#444444] bg-[#111111]">

                                <span class="text-sm font-bold uppercase text-[#FFFFFF]">
                                    <?= e(mb_substr($comment->user->memb_name, 0, 1)) ?>
                                </span>

                            </div>

                            <div class="min-w-0">

                                <p class="truncate text-sm font-bold text-[#EFEFEF]"
                                    title="<?= e($comment->user->memb_name) ?>">
                                    <?= e($comment->user->memb_name) ?>
                                </p>

                                <p class="mt-1 text-xs text-[#8F8F8F]">
                                    Membro da comunidade
                                </p>

                            </div>

                        </div>

                        <time class="text-xs font-medium text-[#9A9A9A]">
                            <?= e($comment->created_at->format('d/m/Y H:i')) ?>
                        </time>

                    </div>

                    <div class="whitespace-pre-wrap break-words text-sm leading-7 text-[#D4D4D4]"><?= e($comment->comment) ?></div>

                </article>

            <?php endforeach; ?>

        <?php else: ?>

            <div class="border border-[#1a1a1a] bg-[#0d0d0d] px-5 py-10 text-center">

                <h3 class="text-sm font-semibold text-[#EFEFEF]">
                    Nenhum comentário ainda
                </h3>

                <p class="mt-2 text-xs leading-5 text-[#9A9A9A]">
                    Esta publicação ainda não recebeu comentários.
                </p>

            </div>

        <?php endif; ?>

        <?php if (isset($comments) && method_exists($comments, 'links')): ?>

            <div class="min-w-0 border-t border-[#1a1a1a] pt-5">

                <?= $comments->links() ?>

            </div>

        <?php endif; ?>

    </div>

    <?php if ($post->active_comment): ?>

        <div class="mt-4">

            <?php if (auth_check()): ?>

                <?= view('_components.web.alert-message') ?>

                <div class="border border-[#1a1a1a] bg-[#0d0d0d]">

                    <div class="border-b border-[#1a1a1a] bg-[#101010] px-4 py-3">

                        <h3 class="text-sm font-semibold uppercase tracking-wide text-[#D4D4D4]">
                            Deixe seu comentário
                        </h3>

                        <p class="mt-2 text-xs leading-5 text-[#9A9A9A]">
                            Compartilhe sua opinião sobre esta publicação.
                        </p>

                    </div>

                    <form
                        action="<?= e(to('posts.comment', ['post' => $post->slug])) ?>"
                        method="POST"
                        class="space-y-4 p-3 sm:p-4">

                        <?= csrf() ?>

                        <div>

                            <label for="post-comment"
                                class="mb-2 block text-xs font-semibold uppercase tracking-wide text-[#9A9A9A]">
                                Seu comentário
                            </label>

                            <textarea
                                name="comment"
                                id="post-comment"
                                rows="5"
                                placeholder="Escreva seu comentário..."
                                class="w-full min-w-0 resize-y border border-[#202020] bg-[#0d0d0d] p-3 text-sm leading-6 text-[#EFEFEF] outline-none transition-colors placeholder:text-[#8c8c8c] hover:border-[#444444] focus:border-[#444444]"><?= e(request('comment') ?? '') ?></textarea>

                            <?php if (error('comment')): ?>

                                <p class="mt-2 text-xs font-medium text-[#FF6B6B]">
                                    <?= e(error('comment')) ?>
                                </p>

                            <?php endif; ?>

                        </div>

                        <div class="flex flex-col gap-4 border-t border-[#161616] pt-4 sm:flex-row sm:items-center sm:justify-between">

                            <p class="max-w-sm text-xs leading-5 text-[#9A9A9A]">
                                Seu comentário será enviado para a publicação.
                            </p>

                            <div class="w-full sm:w-auto [&_button]:w-full">

                                <?= view('_components.web.button-submit', [
                                    'title' => 'Publicar comentário'
                                ]) ?>

                            </div>

                        </div>

                    </form>

                </div>

            <?php else: ?>

                <div class="border border-[#444444] bg-[#111111] p-4 sm:p-5">

                    <h3 class="text-sm font-bold uppercase text-[#FFFFFF]">
                        Participe da conversa
                    </h3>

                    <p class="mt-3 text-sm leading-6 text-[#D4D4D4]">
                        Para comentar nesta publicação, você precisa estar conectado à sua conta.
                    </p>

                    <p class="mt-3 text-xs font-semibold opacity-80">Faça login na sua conta para participar da conversa.</p>

                </div>

            <?php endif; ?>

        </div>

    <?php else: ?>

        <div class="mt-4 border border-[#1a1a1a] bg-[#0d0d0d] p-4">

            <p class="text-center text-xs font-medium leading-5 text-[#9A9A9A]">
                Os comentários estão encerrados para esta publicação.
            </p>

        </div>

    <?php endif; ?>

</section>
