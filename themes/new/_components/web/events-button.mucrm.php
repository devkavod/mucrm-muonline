<?php /* Botão de destaque da sidebar: leva ao calendário de eventos. */ ?>
<a href="<?= e(to('events')) ?>" class="group relative block overflow-hidden rounded-sm border border-brand-400/40 bg-gradient-to-br from-brand-600 via-brand-700 to-zinc-950 p-5 shadow-[0_0_24px_rgba(47,152,255,.22)] transition hover:border-brand-300 hover:shadow-[0_0_32px_rgba(47,152,255,.4)]">
    <img src="<?= e(src('images/top_class/1.png')) ?>" alt="" class="pointer-events-none absolute inset-0 h-full w-full object-cover object-left opacity-25 mix-blend-luminosity transition duration-700 group-hover:scale-105 group-hover:opacity-35" />
    <span class="pointer-events-none absolute -right-10 -top-10 h-32 w-32 rounded-full bg-brand-300/20 blur-2xl transition group-hover:bg-brand-300/35"></span>

    <span class="relative flex items-center gap-4">
        <span class="relative flex h-14 w-14 shrink-0 items-center justify-center rounded-full border border-brand-200/50 bg-surface/40 text-brand-50">
            <span class="absolute inset-0 animate-ping rounded-full border border-brand-300/40"></span>
            <i data-lucide="calendar-clock" class="h-6 w-6"></i>
        </span>
        <span class="min-w-0 flex-1">
            <span class="block font-serif text-lg font-bold uppercase leading-tight text-white">Eventos Automáticos</span>
            <span class="mt-1.5 block text-xs font-medium text-brand-100">Clique aqui e veja todos os horários</span>
        </span>
        <i data-lucide="chevron-right" class="h-6 w-6 shrink-0 text-brand-50 transition-transform group-hover:translate-x-1"></i>
    </span>
</a>
