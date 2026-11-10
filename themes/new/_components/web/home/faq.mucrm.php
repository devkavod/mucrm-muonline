<?php
/*
 * Perguntas Frequentes da home. Vem dos posts ativos da categoria "Importante" (slug importante):
 * pergunta = título do post; resposta = resumo (descrição do post ou começo do conteúdo)
 * + botão "Ver conteúdo completo" que abre a notícia. Só aparece se houver pelo menos um post.
 *
 * @var array $faq Lista de posts (home_handler::get_faq).
 */
$faq = array_values((array) ($faq ?? []));

$summary = static function ($post): string {
    $text = trim((string) ($post->description ?? ''));

    if ($text === '') {
        $html = str_ireplace(['<br>', '<br/>', '<br />', '</div>', '</p>', '</li>'], ' ', (string) ($post->content ?? ''));
        $text = trim((string) preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags($html), ENT_QUOTES, 'UTF-8')));
    }

    return mb_strlen($text) > 320 ? rtrim(mb_substr($text, 0, 320)) . '…' : $text;
};
?>
<?php if ($faq): ?>
    <section class="relative overflow-hidden rounded-sm border border-zinc-800/60 bg-zinc-950 px-4 py-12 sm:px-10" x-data="{ open: 0 }">
        <img src="<?= e(src('images/top_class/background.jpg')) ?>" alt="" class="pointer-events-none absolute inset-0 h-full w-full object-cover opacity-30" loading="lazy" />
        <span class="pointer-events-none absolute inset-0 bg-gradient-to-b from-zinc-950/30 via-zinc-950/75 to-zinc-950"></span>
        <span class="pointer-events-none absolute inset-x-0 top-0 h-48 bg-[radial-gradient(ellipse_at_top,rgba(47,152,255,.18),transparent_70%)]"></span>

        <header class="relative mx-auto mb-10 max-w-2xl text-center">
            <span class="text-[11px] font-semibold uppercase tracking-[.3em] text-bronze-300">Dúvidas</span>
            <h2 class="mt-2 font-serif text-3xl font-extrabold uppercase leading-none text-bronze-50 drop-shadow-[0_0_14px_rgba(47,152,255,.55)] sm:text-5xl">Perguntas Frequentes</h2>
            <span class="mx-auto mt-4 flex items-center justify-center gap-3">
                <span class="h-px w-16 bg-gradient-to-r from-transparent to-bronze-400"></span>
                <span class="h-2 w-2 rotate-45 border border-bronze-400"></span>
                <span class="h-px w-16 bg-gradient-to-l from-transparent to-bronze-400"></span>
            </span>
            <p class="mt-4 text-sm text-zinc-400">Tudo o que você precisa saber antes de começar a jogar.</p>
        </header>

        <div class="relative mx-auto flex max-w-3xl flex-col gap-3">
            <?php foreach ($faq as $index => $post): ?>
                <?php $text = $summary($post); ?>
                <div :data-open="open === <?= (int) $index ?>"
                    class="group/item overflow-hidden rounded-sm border border-zinc-800/60 bg-zinc-900/80 backdrop-blur-sm transition-colors data-[open=true]:border-brand-500/40 data-[open=true]:bg-zinc-900 data-[open=true]:shadow-[0_0_28px_rgba(47,152,255,.12)]">
                    <button type="button" @click="open = open === <?= (int) $index ?> ? null : <?= (int) $index ?>" :aria-expanded="open === <?= (int) $index ?>"
                        class="flex w-full items-center gap-4 px-4 py-4 text-left transition-colors hover:bg-zinc-800/60 sm:px-6 sm:py-5">
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-sm border border-zinc-700 bg-zinc-950 font-serif text-lg font-bold text-brand-400 transition-colors group-data-[open=true]/item:border-brand-400 group-data-[open=true]/item:bg-gradient-to-br group-data-[open=true]/item:from-brand-600 group-data-[open=true]/item:to-brand-400 group-data-[open=true]/item:text-white">
                            <?= e(str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT)) ?>
                        </span>
                        <span class="min-w-0 flex-1 text-sm font-bold uppercase leading-snug tracking-wide text-zinc-300 transition-colors group-hover/item:text-white group-data-[open=true]/item:text-white sm:text-base"><?= e($post->title) ?></span>
                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full border border-zinc-700 text-zinc-400 transition group-data-[open=true]/item:rotate-180 group-data-[open=true]/item:border-brand-400 group-data-[open=true]/item:text-brand-400">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4" aria-hidden="true"><path d="m6 9 6 6 6-6" /></svg>
                        </span>
                    </button>

                    <div class="grid grid-rows-[0fr] transition-[grid-template-rows] duration-300 ease-out group-data-[open=true]/item:grid-rows-[1fr]">
                        <div class="overflow-hidden">
                            <div class="flex flex-col items-start gap-4 border-t border-zinc-800/60 px-4 pb-5 pt-4 sm:pl-[5.25rem] sm:pr-8">
                                <?php if ($text !== ''): ?>
                                    <p class="w-full break-words text-sm leading-relaxed text-zinc-400 [overflow-wrap:anywhere]"><?= e($text) ?></p>
                                <?php endif; ?>
                                <a href="<?= e(to('posts.show', ['post' => $post->slug])) ?>" class="inline-flex h-10 items-center gap-2 rounded bg-gradient-to-r from-brand-600 to-brand-400 px-5 text-sm font-semibold text-white transition-colors hover:from-brand-500 hover:to-brand-300">
                                    <span>Ver conteúdo completo</span>
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6" /></svg>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>
<?php endif; ?>
