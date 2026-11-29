
<section class="min-w-0 border border-[var(--ml-line)] bg-[var(--ml-surface)] p-3 text-[#d7d2c8] sm:p-4">

    <div class="border border-[var(--ml-line)] bg-[var(--ml-panel)] px-4 py-4">

        <div class="flex min-w-0 flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">

            <div class="min-w-0 flex-1">

                <?= view('_components.web.title', ['title' => $post->title]) ?>

                <div class="mt-3 flex flex-wrap items-center gap-x-3 gap-y-2 text-xs text-[var(--ml-mute)]">

                    <span>
                        Publicado por
                        <strong class="font-semibold text-[var(--ml-gold)]">
                            <?= e(config('app.server.name')) ?>
                        </strong>
                    </span>

                    <span class="text-[var(--ml-wood-edge)]">
                        /
                    </span>

                    <time class="font-medium text-[#d7d2c8]">
                        <?= e($post->created_at->format('d/m/Y H:i')) ?>
                    </time>

                </div>

            </div>

            <a href="<?= e(to('posts.all')) ?>"
                class="inline-flex min-h-10 shrink-0 items-center justify-center border border-[var(--ml-line)] bg-[var(--ml-surface)] px-4 py-2 text-xs font-semibold text-[#d7d2c8] transition-colors hover:border-[var(--ml-accent)] hover:bg-[var(--ml-line)] hover:text-[var(--ml-text)]">

                Voltar aos posts

            </a>

        </div>

    </div>

    <?php if ($post->image): ?>

        <div class="mt-3 border border-[var(--ml-line)] bg-[var(--ml-panel)] p-2 sm:p-3">

            <div class="overflow-hidden border border-[var(--ml-line)]">

                <img
                    src="<?= e(src('platform/posts/' . $post->image)) ?>"
                    alt="<?= e($post->title) ?>"
                    class="h-52 w-full object-cover sm:h-72 lg:h-80" />

            </div>

        </div>

    <?php endif; ?>

    <article class="mt-3 min-w-0 border border-[var(--ml-line)] bg-[var(--ml-panel-2)] p-4 sm:p-6">

        <div class="prose prose-invert prose-zinc max-w-none min-w-0 break-words text-sm leading-7 text-[#d7d2c8] sm:text-base sm:leading-8
            prose-headings:font-bold prose-headings:tracking-tight prose-headings:text-[var(--ml-text)]
            prose-h1:text-2xl prose-h2:text-xl prose-h3:text-lg
            prose-p:text-[#d7d2c8]
            prose-strong:text-[var(--ml-text)]
            prose-a:font-semibold prose-a:text-[var(--ml-gold)] hover:prose-a:text-[var(--ml-gold)]
            prose-li:text-[#d7d2c8]
            prose-blockquote:border-[var(--ml-accent)] prose-blockquote:text-[#cfc8ba]
            prose-hr:border-[var(--ml-line)]
            prose-img:rounded-none prose-img:border prose-img:border-[var(--ml-line)]
            prose-code:text-[var(--ml-gold)]
            prose-pre:max-w-full prose-pre:overflow-x-auto prose-pre:rounded-none prose-pre:border prose-pre:border-[var(--ml-line)] prose-pre:bg-[var(--ml-panel)]
            prose-th:text-[var(--ml-text)]
            prose-td:border-[var(--ml-line)]">

            <?= $post->content ?>

        </div>

    </article>

    <div class="mt-4 border border-[var(--ml-line)] bg-[var(--ml-panel)] px-4 py-3">

        <div class="min-w-0">

            <?= view('_components.web.title', ['title' => 'Comentários']) ?>

            <p class="mt-2 text-xs leading-5 text-[var(--ml-mute)]">
                Acompanhe a conversa sobre esta publicação.
            </p>

        </div>
        
        <div class="flex flex-wrap items-center justify-between gap-3">


            <?php if ($post->active_comment): ?>

                <span class="shrink-0 border border-[var(--ml-wood-edge)] bg-[var(--ml-wood)] px-3 py-2 text-xs font-semibold text-[var(--ml-gold)]">
                    Comentários abertos
                </span>

            <?php else: ?>

                <span class="shrink-0 border border-[var(--ml-line)] bg-[var(--ml-surface)] px-3 py-2 text-xs font-semibold text-[var(--ml-mute)]">
                    Comentários encerrados
                </span>

            <?php endif; ?>

        </div>

    </div>

    <div class="mt-3 space-y-2">

        <?php if (count($comments ?? []) > 0): ?>

            <?php foreach ($comments as $comment): ?>

                <article class="min-w-0 border border-[var(--ml-line)] bg-[var(--ml-panel-2)] p-3 transition-colors hover:border-[var(--ml-wood-edge)] sm:p-4">

                    <div class="mb-3 flex min-w-0 flex-wrap items-center justify-between gap-3 border-b border-[var(--ml-line)] pb-3">

                        <div class="flex min-w-0 items-center gap-3">

                            <div class="flex size-10 shrink-0 items-center justify-center border border-[var(--ml-wood-edge)] bg-[var(--ml-wood)]">

                                <span class="text-sm font-bold uppercase text-[var(--ml-gold)]">
                                    <?= e(mb_substr($comment->user->memb_name, 0, 1)) ?>
                                </span>

                            </div>

                            <div class="min-w-0">

                                <p class="truncate text-sm font-bold text-[var(--ml-text)]"
                                    title="<?= e($comment->user->memb_name) ?>">
                                    <?= e($comment->user->memb_name) ?>
                                </p>

                                <p class="mt-1 text-xs text-[var(--ml-mute)]">
                                    Membro da comunidade
                                </p>

                            </div>

                        </div>

                        <time class="text-xs font-medium text-[var(--ml-mute)]">
                            <?= e($comment->created_at->format('d/m/Y H:i')) ?>
                        </time>

                    </div>

                    <div class="whitespace-pre-wrap break-words text-sm leading-7 text-[#d7d2c8]"><?= e($comment->comment) ?></div>

                </article>

            <?php endforeach; ?>

        <?php else: ?>

            <div class="border border-[var(--ml-line)] bg-[var(--ml-panel-2)] px-5 py-10 text-center">

                <h3 class="text-sm font-semibold text-[var(--ml-text)]">
                    Nenhum comentário ainda
                </h3>

                <p class="mt-2 text-xs leading-5 text-[var(--ml-mute)]">
                    Esta publicação ainda não recebeu comentários.
                </p>

            </div>

        <?php endif; ?>

        <?php if (isset($comments) && method_exists($comments, 'links')): ?>

            <div class="min-w-0 border-t border-[var(--ml-line)] pt-5">

                <?= $comments->links() ?>

            </div>

        <?php endif; ?>

    </div>

    <?php if ($post->active_comment): ?>

        <div class="mt-4">

            <?php if (auth_check()): ?>

                <?= view('_components.web.alert-message') ?>

                <div class="border border-[var(--ml-line)] bg-[var(--ml-panel-2)]">

                    <div class="border-b border-[var(--ml-line)] bg-[var(--ml-panel)] px-4 py-3">

                        <h3 class="text-sm font-semibold uppercase tracking-wide text-[#d7d2c8]">
                            Deixe seu comentário
                        </h3>

                        <p class="mt-2 text-xs leading-5 text-[var(--ml-mute)]">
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
                                class="mb-2 block text-xs font-semibold uppercase tracking-wide text-[var(--ml-mute)]">
                                Seu comentário
                            </label>

                            <textarea
                                name="comment"
                                id="post-comment"
                                rows="5"
                                placeholder="Escreva seu comentário..."
                                class="w-full min-w-0 resize-y border border-[var(--ml-line)] bg-[var(--ml-surface)] p-3 text-sm leading-6 text-[var(--ml-text)] outline-none transition-colors placeholder:text-[#7a756c] hover:border-[var(--ml-wood-edge)] focus:border-[var(--ml-accent)]"><?= e(request('comment') ?? '') ?></textarea>

                            <?php if (error('comment')): ?>

                                <p class="mt-2 text-xs font-medium text-[#F65151]">
                                    <?= e(error('comment')) ?>
                                </p>

                            <?php endif; ?>

                        </div>

                        <div class="flex flex-col gap-4 border-t border-[var(--ml-line)] pt-4 sm:flex-row sm:items-center sm:justify-between">

                            <p class="max-w-sm text-xs leading-5 text-[var(--ml-mute)]">
                                Seu comentário será enviado para a publicação.
                            </p>

                            <div class="w-full sm:w-auto [&_button]:min-h-11 [&_button]:w-full [&_button]:rounded-none [&_button]:border-0 [&_button]:bg-[var(--ml-accent)] [&_button]:px-5 [&_button]:text-sm [&_button]:font-bold [&_button]:uppercase [&_button]:text-[var(--ml-on-accent)] [&_button]:hover:bg-[var(--ml-accent-deep)] sm:[&_button]:min-w-44">

                                <?= view('_components.web.button-submit', [
                                    'title' => 'Publicar comentário'
                                ]) ?>

                            </div>

                        </div>

                    </form>

                </div>

            <?php else: ?>

                <div class="border border-[var(--ml-wood-edge)] bg-[var(--ml-wood)] p-4 sm:p-5">

                    <h3 class="text-sm font-bold uppercase text-[var(--ml-gold)]">
                        Participe da conversa
                    </h3>

                    <p class="mt-3 text-sm leading-6 text-[#d7d2c8]">
                        Para comentar nesta publicação, você precisa estar conectado à sua conta.
                    </p>

                    <a href="<?= e(to('user.auth')) ?>"
                        class="mt-4 inline-flex min-h-10 items-center justify-center bg-[var(--ml-accent)] px-5 py-2.5 text-xs font-bold uppercase text-[var(--ml-on-accent)] transition-colors hover:bg-[var(--ml-accent-deep)]">

                        Acessar minha conta

                    </a>

                </div>

            <?php endif; ?>

        </div>

    <?php else: ?>

        <div class="mt-4 border border-[var(--ml-line)] bg-[var(--ml-panel-2)] p-4">

            <p class="text-center text-xs font-medium leading-5 text-[var(--ml-mute)]">
                Os comentários estão encerrados para esta publicação.
            </p>

        </div>

    <?php endif; ?>

</section>
