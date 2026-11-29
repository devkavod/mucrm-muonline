
<section class="min-w-0 border border-[#E4DDD2] bg-[#FFFFFF] p-3 text-[#3B332C] sm:p-4">

    <div class="border border-[#E4DDD2] bg-[#FAF7F2] px-4 py-4">

        <div class="flex min-w-0 flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">

            <div class="min-w-0 flex-1">

                <?= view('_components.web.title', ['title' => $post->title]) ?>

                <div class="mt-3 flex flex-wrap items-center gap-x-3 gap-y-2 text-xs text-[#7C7268]">

                    <span>
                        Publicado por
                        <strong class="font-semibold text-[#B3261E]">
                            <?= e(config('app.server.name')) ?>
                        </strong>
                    </span>

                    <span class="text-[#555555]">
                        /
                    </span>

                    <time class="font-medium text-[#3B332C]">
                        <?= e($post->created_at->format('d/m/Y H:i')) ?>
                    </time>

                </div>

            </div>

            <a href="<?= e(to('posts.all')) ?>"
                class="inline-flex min-h-10 shrink-0 items-center justify-center border border-[#E4DDD2] bg-[#F6F2EC] px-4 py-2 text-xs font-semibold text-[#3B332C] transition-colors hover:border-[#B3261E] hover:bg-[#F3EDE4] hover:text-[#2A211B]">

                Voltar aos posts

            </a>

        </div>

    </div>

    <?php if ($post->image): ?>

        <div class="mt-3 border border-[#E4DDD2] bg-[#FAF7F2] p-2 sm:p-3">

            <div class="overflow-hidden border border-[#EAE4DA]">

                <img
                    src="<?= e(src('platform/posts/' . $post->image)) ?>"
                    alt="<?= e($post->title) ?>"
                    class="h-52 w-full object-cover sm:h-72 lg:h-80" />

            </div>

        </div>

    <?php endif; ?>

    <article class="mt-3 min-w-0 border border-[#E4DDD2] bg-[#FFFFFF] p-4 sm:p-6">

        <div class="prose prose-invert prose-zinc max-w-none min-w-0 break-words text-sm leading-7 text-[#3B332C] sm:text-base sm:leading-8
            prose-headings:font-bold prose-headings:tracking-tight prose-headings:text-[#2A211B]
            prose-h1:text-2xl prose-h2:text-xl prose-h3:text-lg
            prose-p:text-[#3B332C]
            prose-strong:text-[#2A211B]
            prose-a:font-semibold prose-a:text-[#B3261E] hover:prose-a:text-[#B3261E]
            prose-li:text-[#3B332C]
            prose-blockquote:border-[#B3261E] prose-blockquote:text-[#5C5249]
            prose-hr:border-[#E4DDD2]
            prose-img:rounded-none prose-img:border prose-img:border-[#EAE4DA]
            prose-code:text-[#B3261E]
            prose-pre:max-w-full prose-pre:overflow-x-auto prose-pre:rounded-none prose-pre:border prose-pre:border-[#EAE4DA] prose-pre:bg-[#FAF7F2]
            prose-th:text-[#2A211B]
            prose-td:border-[#EAE4DA]">

            <?= $post->content ?>

        </div>

    </article>

    <div class="mt-4 border border-[#E4DDD2] bg-[#FAF7F2] px-4 py-3">

        <div class="min-w-0">

            <?= view('_components.web.title', ['title' => 'Comentários']) ?>

            <p class="mt-2 text-xs leading-5 text-[#7C7268]">
                Acompanhe a conversa sobre esta publicação.
            </p>

        </div>
        
        <div class="flex flex-wrap items-center justify-between gap-3">


            <?php if ($post->active_comment): ?>

                <span class="shrink-0 border border-[#EBCFC6] bg-[#FBEFE9] px-3 py-2 text-xs font-semibold text-[#B3261E]">
                    Comentários abertos
                </span>

            <?php else: ?>

                <span class="shrink-0 border border-[#E4DDD2] bg-[#FFFFFF] px-3 py-2 text-xs font-semibold text-[#7C7268]">
                    Comentários encerrados
                </span>

            <?php endif; ?>

        </div>

    </div>

    <div class="mt-3 space-y-2">

        <?php if (count($comments ?? []) > 0): ?>

            <?php foreach ($comments as $comment): ?>

                <article class="min-w-0 border border-[#E4DDD2] bg-[#FFFFFF] p-3 transition-colors hover:border-[#C9BEAD] sm:p-4">

                    <div class="mb-3 flex min-w-0 flex-wrap items-center justify-between gap-3 border-b border-[#EAE4DA] pb-3">

                        <div class="flex min-w-0 items-center gap-3">

                            <div class="flex size-10 shrink-0 items-center justify-center border border-[#EBCFC6] bg-[#FBEFE9]">

                                <span class="text-sm font-bold uppercase text-[#B3261E]">
                                    <?= e(mb_substr($comment->user->memb_name, 0, 1)) ?>
                                </span>

                            </div>

                            <div class="min-w-0">

                                <p class="truncate text-sm font-bold text-[#2A211B]"
                                    title="<?= e($comment->user->memb_name) ?>">
                                    <?= e($comment->user->memb_name) ?>
                                </p>

                                <p class="mt-1 text-xs text-[#8A8178]">
                                    Membro da comunidade
                                </p>

                            </div>

                        </div>

                        <time class="text-xs font-medium text-[#7C7268]">
                            <?= e($comment->created_at->format('d/m/Y H:i')) ?>
                        </time>

                    </div>

                    <div class="whitespace-pre-wrap break-words text-sm leading-7 text-[#3B332C]"><?= e($comment->comment) ?></div>

                </article>

            <?php endforeach; ?>

        <?php else: ?>

            <div class="border border-[#E4DDD2] bg-[#FFFFFF] px-5 py-10 text-center">

                <h3 class="text-sm font-semibold text-[#2A211B]">
                    Nenhum comentário ainda
                </h3>

                <p class="mt-2 text-xs leading-5 text-[#7C7268]">
                    Esta publicação ainda não recebeu comentários.
                </p>

            </div>

        <?php endif; ?>

        <?php if (isset($comments) && method_exists($comments, 'links')): ?>

            <div class="min-w-0 border-t border-[#E4DDD2] pt-5">

                <?= $comments->links() ?>

            </div>

        <?php endif; ?>

    </div>

    <?php if ($post->active_comment): ?>

        <div class="mt-4">

            <?php if (auth_check()): ?>

                <?= view('_components.web.alert-message') ?>

                <div class="border border-[#E4DDD2] bg-[#FFFFFF]">

                    <div class="border-b border-[#E4DDD2] bg-[#FAF7F2] px-4 py-3">

                        <h3 class="text-sm font-semibold uppercase tracking-wide text-[#3B332C]">
                            Deixe seu comentário
                        </h3>

                        <p class="mt-2 text-xs leading-5 text-[#7C7268]">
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
                                class="mb-2 block text-xs font-semibold uppercase tracking-wide text-[#7C7268]">
                                Seu comentário
                            </label>

                            <textarea
                                name="comment"
                                id="post-comment"
                                rows="5"
                                placeholder="Escreva seu comentário..."
                                class="w-full min-w-0 resize-y border border-[#D8CFC1] bg-[#FFFFFF] p-3 text-sm leading-6 text-[#2A211B] outline-none transition-colors placeholder:text-[#9A9086] hover:border-[#C9BEAD] focus:border-[#B3261E]"><?= e(request('comment') ?? '') ?></textarea>

                            <?php if (error('comment')): ?>

                                <p class="mt-2 text-xs font-medium text-[#C0392B]">
                                    <?= e(error('comment')) ?>
                                </p>

                            <?php endif; ?>

                        </div>

                        <div class="flex flex-col gap-4 border-t border-[#EAE4DA] pt-4 sm:flex-row sm:items-center sm:justify-between">

                            <p class="max-w-sm text-xs leading-5 text-[#7C7268]">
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

                <div class="border border-[#EBCFC6] bg-[#FBEFE9] p-4 sm:p-5">

                    <h3 class="text-sm font-bold uppercase text-[#B3261E]">
                        Participe da conversa
                    </h3>

                    <p class="mt-3 text-sm leading-6 text-[#3B332C]">
                        Para comentar nesta publicação, você precisa estar conectado à sua conta.
                    </p>

                    <a href="<?= e(to('user.auth')) ?>"
                        class="mt-4 inline-flex min-h-10 items-center justify-center bg-[#B3832F] px-5 py-2.5 text-xs font-bold uppercase text-[#2A1A08] transition-colors hover:bg-[#C99A43]">

                        Acessar minha conta

                    </a>

                </div>

            <?php endif; ?>

        </div>

    <?php else: ?>

        <div class="mt-4 border border-[#E4DDD2] bg-[#FFFFFF] p-4">

            <p class="text-center text-xs font-medium leading-5 text-[#7C7268]">
                Os comentários estão encerrados para esta publicação.
            </p>

        </div>

    <?php endif; ?>

</section>
