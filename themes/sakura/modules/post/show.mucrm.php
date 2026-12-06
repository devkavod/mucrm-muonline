
<section class="min-w-0 border border-[#D7DEDF] bg-[#FFFFFF] p-3 text-[#313636] sm:p-4">

    <div class="border border-[#D7DEDF] bg-[#F4F8F8] px-4 py-4">

        <div class="flex min-w-0 flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">

            <div class="min-w-0 flex-1">

                <?= view('_components.web.title', ['title' => $post->title]) ?>

                <div class="mt-3 flex flex-wrap items-center gap-x-3 gap-y-2 text-xs text-[#6E7576]">

                    <span>
                        Publicado por
                        <strong class="font-semibold text-[#34989D]">
                            <?= e(config('app.server.name')) ?>
                        </strong>
                    </span>

                    <span class="text-[#555555]">
                        /
                    </span>

                    <time class="font-medium text-[#313636]">
                        <?= e($post->created_at->format('d/m/Y H:i')) ?>
                    </time>

                </div>

            </div>

            <a href="<?= e(to('posts.all')) ?>"
                class="inline-flex min-h-10 shrink-0 items-center justify-center border border-[#D7DEDF] bg-[#EFF3F3] px-4 py-2 text-xs font-semibold text-[#313636] transition-colors hover:border-[#34989D] hover:bg-[#E8EEEF] hover:text-[#202525]">

                Voltar aos posts

            </a>

        </div>

    </div>

    <?php if ($post->image): ?>

        <div class="mt-3 border border-[#D7DEDF] bg-[#F4F8F8] p-2 sm:p-3">

            <div class="overflow-hidden border border-[#DEE5E6]">

                <img
                    src="<?= e(src('platform/posts/' . $post->image)) ?>"
                    alt="<?= e($post->title) ?>"
                    class="h-52 w-full object-cover sm:h-72 lg:h-80" />

            </div>

        </div>

    <?php endif; ?>

    <article class="mt-3 min-w-0 border border-[#D7DEDF] bg-[#FFFFFF] p-4 sm:p-6">

        <div class="prose prose-invert prose-zinc max-w-none min-w-0 break-words text-sm leading-7 text-[#313636] sm:text-base sm:leading-8
            prose-headings:font-bold prose-headings:tracking-tight prose-headings:text-[#202525]
            prose-h1:text-2xl prose-h2:text-xl prose-h3:text-lg
            prose-p:text-[#313636]
            prose-strong:text-[#202525]
            prose-a:font-semibold prose-a:text-[#34989D] hover:prose-a:text-[#34989D]
            prose-li:text-[#313636]
            prose-blockquote:border-[#34989D] prose-blockquote:text-[#4F5656]
            prose-hr:border-[#D7DEDF]
            prose-img:rounded-none prose-img:border prose-img:border-[#DEE5E6]
            prose-code:text-[#34989D]
            prose-pre:max-w-full prose-pre:overflow-x-auto prose-pre:rounded-none prose-pre:border prose-pre:border-[#DEE5E6] prose-pre:bg-[#F4F8F8]
            prose-th:text-[#202525]
            prose-td:border-[#DEE5E6]">

            <?= $post->content ?>

        </div>

    </article>

    <div class="mt-4 border border-[#D7DEDF] bg-[#F4F8F8] px-4 py-3">

        <div class="min-w-0">

            <?= view('_components.web.title', ['title' => 'Comentários']) ?>

            <p class="mt-2 text-xs leading-5 text-[#6E7576]">
                Acompanhe a conversa sobre esta publicação.
            </p>

        </div>
        
        <div class="flex flex-wrap items-center justify-between gap-3">


            <?php if ($post->active_comment): ?>

                <span class="shrink-0 border border-[#D4DCDD] bg-[#EFF4F5] px-3 py-2 text-xs font-semibold text-[#34989D]">
                    Comentários abertos
                </span>

            <?php else: ?>

                <span class="shrink-0 border border-[#D7DEDF] bg-[#FFFFFF] px-3 py-2 text-xs font-semibold text-[#6E7576]">
                    Comentários encerrados
                </span>

            <?php endif; ?>

        </div>

    </div>

    <div class="mt-3 space-y-2">

        <?php if (count($comments ?? []) > 0): ?>

            <?php foreach ($comments as $comment): ?>

                <article class="min-w-0 border border-[#D7DEDF] bg-[#FFFFFF] p-3 transition-colors hover:border-[#B5C0C1] sm:p-4">

                    <div class="mb-3 flex min-w-0 flex-wrap items-center justify-between gap-3 border-b border-[#DEE5E6] pb-3">

                        <div class="flex min-w-0 items-center gap-3">

                            <div class="flex size-10 shrink-0 items-center justify-center border border-[#D4DCDD] bg-[#EFF4F5]">

                                <span class="text-sm font-bold uppercase text-[#34989D]">
                                    <?= e(mb_substr($comment->user->memb_name, 0, 1)) ?>
                                </span>

                            </div>

                            <div class="min-w-0">

                                <p class="truncate text-sm font-bold text-[#202525]"
                                    title="<?= e($comment->user->memb_name) ?>">
                                    <?= e($comment->user->memb_name) ?>
                                </p>

                                <p class="mt-1 text-xs text-[#7D8485]">
                                    Membro da comunidade
                                </p>

                            </div>

                        </div>

                        <time class="text-xs font-medium text-[#6E7576]">
                            <?= e($comment->created_at->format('d/m/Y H:i')) ?>
                        </time>

                    </div>

                    <div class="whitespace-pre-wrap break-words text-sm leading-7 text-[#313636]"><?= e($comment->comment) ?></div>

                </article>

            <?php endforeach; ?>

        <?php else: ?>

            <div class="border border-[#D7DEDF] bg-[#FFFFFF] px-5 py-10 text-center">

                <h3 class="text-sm font-semibold text-[#202525]">
                    Nenhum comentário ainda
                </h3>

                <p class="mt-2 text-xs leading-5 text-[#6E7576]">
                    Esta publicação ainda não recebeu comentários.
                </p>

            </div>

        <?php endif; ?>

        <?php if (isset($comments) && method_exists($comments, 'links')): ?>

            <div class="min-w-0 border-t border-[#D7DEDF] pt-5">

                <?= $comments->links() ?>

            </div>

        <?php endif; ?>

    </div>

    <?php if ($post->active_comment): ?>

        <div class="mt-4">

            <?php if (auth_check()): ?>

                <?= view('_components.web.alert-message') ?>

                <div class="border border-[#D7DEDF] bg-[#FFFFFF]">

                    <div class="border-b border-[#D7DEDF] bg-[#F4F8F8] px-4 py-3">

                        <h3 class="text-sm font-semibold uppercase tracking-wide text-[#313636]">
                            Deixe seu comentário
                        </h3>

                        <p class="mt-2 text-xs leading-5 text-[#6E7576]">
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
                                class="mb-2 block text-xs font-semibold uppercase tracking-wide text-[#6E7576]">
                                Seu comentário
                            </label>

                            <textarea
                                name="comment"
                                id="post-comment"
                                rows="5"
                                placeholder="Escreva seu comentário..."
                                class="w-full min-w-0 resize-y border border-[#C8D0D1] bg-[#FFFFFF] p-3 text-sm leading-6 text-[#202525] outline-none transition-colors placeholder:text-[#8C9394] hover:border-[#B5C0C1] focus:border-[#34989D]"><?= e(request('comment') ?? '') ?></textarea>

                            <?php if (error('comment')): ?>

                                <p class="mt-2 text-xs font-medium text-[#D14B66]">
                                    <?= e(error('comment')) ?>
                                </p>

                            <?php endif; ?>

                        </div>

                        <div class="flex flex-col gap-4 border-t border-[#DEE5E6] pt-4 sm:flex-row sm:items-center sm:justify-between">

                            <p class="max-w-sm text-xs leading-5 text-[#6E7576]">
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

                <div class="border border-[#D4DCDD] bg-[#EFF4F5] p-4 sm:p-5">

                    <h3 class="text-sm font-bold uppercase text-[#34989D]">
                        Participe da conversa
                    </h3>

                    <p class="mt-3 text-sm leading-6 text-[#313636]">
                        Para comentar nesta publicação, você precisa estar conectado à sua conta.
                    </p>

                    <p class="mt-3 text-xs font-semibold opacity-80">Faça login na sua conta para participar da conversa.</p>

                </div>

            <?php endif; ?>

        </div>

    <?php else: ?>

        <div class="mt-4 border border-[#D7DEDF] bg-[#FFFFFF] p-4">

            <p class="text-center text-xs font-medium leading-5 text-[#6E7576]">
                Os comentários estão encerrados para esta publicação.
            </p>

        </div>

    <?php endif; ?>

</section>
