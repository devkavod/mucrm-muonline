
<section class="min-w-0 border border-[#3C3C39] bg-[#252424] p-3 text-[#C5C6BE] sm:p-4">

    <div class="border border-[#3A3A3A] bg-[#101010] px-4 py-4">

        <div class="flex min-w-0 flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">

            <div class="min-w-0 flex-1">

                <?= view('_components.web.title', ['title' => $post->title]) ?>

                <div class="mt-3 flex flex-wrap items-center gap-x-3 gap-y-2 text-xs text-[#9D9D9D]">

                    <span>
                        Publicado por
                        <strong class="font-semibold text-[#BAD8ED]">
                            <?= e(config('app.server.name')) ?>
                        </strong>
                    </span>

                    <span class="text-[#555555]">
                        /
                    </span>

                    <time class="font-medium text-[#C5C6BE]">
                        <?= e($post->created_at->format('d/m/Y H:i')) ?>
                    </time>

                </div>

            </div>

            <a href="<?= e(to('posts.all')) ?>"
                class="inline-flex min-h-10 shrink-0 items-center justify-center border border-[#3C3C39] bg-[#201F1F] px-4 py-2 text-xs font-semibold text-[#C5C6BE] transition-colors hover:border-[#0D74BC] hover:bg-[#292929] hover:text-white">

                Voltar aos posts

            </a>

        </div>

    </div>

    <?php if ($post->image): ?>

        <div class="mt-3 border border-[#3C3C39] bg-[#101010] p-2 sm:p-3">

            <div class="overflow-hidden border border-[#353535]">

                <img
                    src="<?= e(src('platform/posts/' . $post->image)) ?>"
                    alt="<?= e($post->title) ?>"
                    class="h-52 w-full object-cover sm:h-72 lg:h-80" />

            </div>

        </div>

    <?php endif; ?>

    <article class="mt-3 min-w-0 border border-[#3C3C39] bg-[#171717] p-4 sm:p-6">

        <div class="prose prose-invert prose-zinc max-w-none min-w-0 break-words text-sm leading-7 text-[#C5C6BE] sm:text-base sm:leading-8
            prose-headings:font-bold prose-headings:tracking-tight prose-headings:text-white
            prose-h1:text-2xl prose-h2:text-xl prose-h3:text-lg
            prose-p:text-[#C5C6BE]
            prose-strong:text-white
            prose-a:font-semibold prose-a:text-[#0D96F1] hover:prose-a:text-[#BAD8ED]
            prose-li:text-[#C5C6BE]
            prose-blockquote:border-[#0D74BC] prose-blockquote:text-[#B5B5B5]
            prose-hr:border-[#3C3C39]
            prose-img:rounded-none prose-img:border prose-img:border-[#353535]
            prose-code:text-[#BAD8ED]
            prose-pre:max-w-full prose-pre:overflow-x-auto prose-pre:rounded-none prose-pre:border prose-pre:border-[#353535] prose-pre:bg-[#101010]
            prose-th:text-white
            prose-td:border-[#353535]">

            <?= $post->content ?>

        </div>

    </article>

    <div class="mt-4 border border-[#3A3A3A] bg-[#101010] px-4 py-3">

        <div class="min-w-0">

            <?= view('_components.web.title', ['title' => 'Comentários']) ?>

            <p class="mt-2 text-xs leading-5 text-[#9D9D9D]">
                Acompanhe a conversa sobre esta publicação.
            </p>

        </div>
        
        <div class="flex flex-wrap items-center justify-between gap-3">


            <?php if ($post->active_comment): ?>

                <span class="shrink-0 border border-[#244B65] bg-[#092F4A] px-3 py-2 text-xs font-semibold text-[#BAD8ED]">
                    Comentários abertos
                </span>

            <?php else: ?>

                <span class="shrink-0 border border-[#3C3C39] bg-[#252424] px-3 py-2 text-xs font-semibold text-[#9D9D9D]">
                    Comentários encerrados
                </span>

            <?php endif; ?>

        </div>

    </div>

    <div class="mt-3 space-y-2">

        <?php if (count($comments ?? []) > 0): ?>

            <?php foreach ($comments as $comment): ?>

                <article class="min-w-0 border border-[#3C3C39] bg-[#171717] p-3 transition-colors hover:border-[#555555] sm:p-4">

                    <div class="mb-3 flex min-w-0 flex-wrap items-center justify-between gap-3 border-b border-[#353535] pb-3">

                        <div class="flex min-w-0 items-center gap-3">

                            <div class="flex size-10 shrink-0 items-center justify-center border border-[#244B65] bg-[#092F4A]">

                                <span class="text-sm font-bold uppercase text-[#BAD8ED]">
                                    <?= e(mb_substr($comment->user->memb_name, 0, 1)) ?>
                                </span>

                            </div>

                            <div class="min-w-0">

                                <p class="truncate text-sm font-bold text-white"
                                    title="<?= e($comment->user->memb_name) ?>">
                                    <?= e($comment->user->memb_name) ?>
                                </p>

                                <p class="mt-1 text-xs text-[#858585]">
                                    Membro da comunidade
                                </p>

                            </div>

                        </div>

                        <time class="text-xs font-medium text-[#9D9D9D]">
                            <?= e($comment->created_at->format('d/m/Y H:i')) ?>
                        </time>

                    </div>

                    <div class="whitespace-pre-wrap break-words text-sm leading-7 text-[#C5C6BE]"><?= e($comment->comment) ?></div>

                </article>

            <?php endforeach; ?>

        <?php else: ?>

            <div class="border border-[#3C3C39] bg-[#171717] px-5 py-10 text-center">

                <h3 class="text-sm font-semibold text-white">
                    Nenhum comentário ainda
                </h3>

                <p class="mt-2 text-xs leading-5 text-[#9D9D9D]">
                    Esta publicação ainda não recebeu comentários.
                </p>

            </div>

        <?php endif; ?>

        <?php if (isset($comments) && method_exists($comments, 'links')): ?>

            <div class="min-w-0 border-t border-[#3C3C39] pt-5">

                <?= $comments->links() ?>

            </div>

        <?php endif; ?>

    </div>

    <?php if ($post->active_comment): ?>

        <div class="mt-4">

            <?php if (auth_check()): ?>

                <?= view('_components.web.alert-message') ?>

                <div class="border border-[#3C3C39] bg-[#171717]">

                    <div class="border-b border-[#3C3C39] bg-[#101010] px-4 py-3">

                        <h3 class="text-sm font-semibold uppercase tracking-wide text-[#C5C6BE]">
                            Deixe seu comentário
                        </h3>

                        <p class="mt-2 text-xs leading-5 text-[#9D9D9D]">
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
                                class="mb-2 block text-xs font-semibold uppercase tracking-wide text-[#9D9D9D]">
                                Seu comentário
                            </label>

                            <textarea
                                name="comment"
                                id="post-comment"
                                rows="5"
                                placeholder="Escreva seu comentário..."
                                class="w-full min-w-0 resize-y border border-[#3E3E3E] bg-[#252424] p-3 text-sm leading-6 text-white outline-none transition-colors placeholder:text-[#737376] hover:border-[#555555] focus:border-[#0D74BC]"><?= e(request('comment') ?? '') ?></textarea>

                            <?php if (error('comment')): ?>

                                <p class="mt-2 text-xs font-medium text-[#F65151]">
                                    <?= e(error('comment')) ?>
                                </p>

                            <?php endif; ?>

                        </div>

                        <div class="flex flex-col gap-4 border-t border-[#353535] pt-4 sm:flex-row sm:items-center sm:justify-between">

                            <p class="max-w-sm text-xs leading-5 text-[#9D9D9D]">
                                Seu comentário será enviado para a publicação.
                            </p>

                            <div class="w-full sm:w-auto [&_button]:min-h-11 [&_button]:w-full [&_button]:rounded-none [&_button]:border-0 [&_button]:bg-[#044573] [&_button]:px-5 [&_button]:text-sm [&_button]:font-bold [&_button]:uppercase [&_button]:text-white [&_button]:hover:bg-[#1167A4] sm:[&_button]:min-w-44">

                                <?= view('_components.web.button-submit', [
                                    'title' => 'Publicar comentário'
                                ]) ?>

                            </div>

                        </div>

                    </form>

                </div>

            <?php else: ?>

                <div class="border border-[#244B65] bg-[#14212A] p-4 sm:p-5">

                    <h3 class="text-sm font-bold uppercase text-[#BAD8ED]">
                        Participe da conversa
                    </h3>

                    <p class="mt-3 text-sm leading-6 text-[#C5C6BE]">
                        Para comentar nesta publicação, você precisa estar conectado à sua conta.
                    </p>

                    <a href="<?= e(to('user.auth')) ?>"
                        class="mt-4 inline-flex min-h-10 items-center justify-center bg-[#044573] px-5 py-2.5 text-xs font-bold uppercase text-white transition-colors hover:bg-[#1167A4]">

                        Acessar minha conta

                    </a>

                </div>

            <?php endif; ?>

        </div>

    <?php else: ?>

        <div class="mt-4 border border-[#3C3C39] bg-[#171717] p-4">

            <p class="text-center text-xs font-medium leading-5 text-[#9D9D9D]">
                Os comentários estão encerrados para esta publicação.
            </p>

        </div>

    <?php endif; ?>

</section>
