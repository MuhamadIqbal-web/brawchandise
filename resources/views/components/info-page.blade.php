@props(['title'])

@php
    $pages = [
        'tentang' => 'Tentang kami',
        'faq' => 'FAQ',
        'syarat-ketentuan' => 'Syarat & Ketentuan',
        'kebijakan-privasi' => 'Kebijakan Privasi',
    ];
@endphp

<main class="wrap pb-12">
    <nav class="pb-4 pt-5 text-xs text-muted" aria-label="Breadcrumb">
        <a href="{{ route('home') }}">Beranda</a> / <span class="text-ink">{{ $title }}</span>
    </nav>

    <div class="grid items-start gap-8 lg:grid-cols-[220px_1fr]">
        <aside class="flex flex-wrap gap-2 lg:sticky lg:top-[76px] lg:flex-col lg:items-start">
            @foreach ($pages as $slug => $label)
                <a href="{{ route('pages.show', $slug) }}"
                   class="chip {{ request()->is('info/'.$slug) ? 'chip-on' : '' }}">{{ $label }}</a>
            @endforeach
        </aside>

        <article class="rounded-[20px] border border-line bg-white p-7 sm:p-9">
            <h1 class="text-[30px] font-extrabold leading-[1.1] tracking-[-.03em] sm:text-[38px]">
                {{ $title }}<span class="text-brand">.</span>
            </h1>
            <div class="mt-5 flex flex-col gap-4 text-[14px] leading-relaxed text-ink-2
                        [&_h2]:mt-4 [&_h2]:text-lg [&_h2]:font-extrabold [&_h2]:tracking-[-.02em] [&_h2]:text-ink
                        [&_ul]:list-disc [&_ul]:pl-5 [&_li]:mt-1 [&_a]:font-semibold [&_a]:text-brand">
                {{ $slot }}
            </div>
        </article>
    </div>
</main>