@props(['content'])

@php
    $hero = $content['hero'];
    $pricing = $content['pricing'];
    $cheapestFinish = collect($pricing['finishes'])->sortBy('price')->first();
@endphp

{{--
    Split hero: the promise on the left, our own work on the right. The photos are portrait shots of
    real jobs, so they sit in a tall frame instead of being stretched across the screen. On phones the
    photo comes first, the heading right under it.
--}}
<section id="home" class="relative isolate overflow-hidden bg-ink text-white">
    <div aria-hidden="true" class="pointer-events-none absolute -top-56 right-[-12rem] -z-10 size-[44rem] rounded-full bg-jade/10 blur-3xl"></div>

    <div class="mx-auto grid max-w-7xl grid-cols-1 items-center gap-6 px-4 pt-5 pb-12 sm:px-6 sm:pt-10 lg:min-h-[calc(100svh-4rem)] lg:grid-cols-12 lg:gap-12 lg:px-8 lg:py-16">
        <div data-reveal class="lg:col-span-7">
            {{-- The label belongs to the heading, so the main heading names what we do ("გასაჭიმი ჭერები"). --}}
            <h1>
                <span class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-1 text-xs font-semibold ring-1 ring-white/20">
                    <span class="size-1.5 rounded-full bg-jade"></span>
                    {{ $hero['eyebrow'] }}
                </span>
                <span class="mt-4 block font-display text-[2rem] leading-[1.15] sm:mt-5 font-semibold text-balance sm:text-5xl lg:text-[3.5rem]">
                    {{ $hero['title'] }}
                </span>
            </h1>

            <p class="mt-4 max-w-xl text-[0.95rem] leading-relaxed text-white/75 sm:mt-5 sm:text-lg">
                {{ $hero['description'] }}
            </p>

            <div class="mt-6 flex flex-col gap-3 sm:mt-8 sm:flex-row">
                <a
                    href="#calculator"
                    class="group inline-flex items-center justify-center gap-2 rounded-lg bg-jade px-6 py-3.5 font-semibold text-white transition-colors hover:bg-jade-700"
                >
                    {{ $hero['primary_cta'] }}
                    <x-icon name="arrow-right" class="size-4 transition-transform group-hover:translate-x-0.5" />
                </a>
                <a
                    href="#projects"
                    class="inline-flex items-center justify-center rounded-lg px-6 py-3.5 font-semibold text-white ring-1 ring-white/25 transition-colors hover:bg-white/10"
                >
                    {{ $hero['secondary_cta'] }}
                </a>
            </div>

            <p class="mt-7 flex flex-wrap items-baseline gap-x-3 gap-y-1 text-sm text-white/55">
                <span>{{ $hero['price_label'] }}</span>
                <x-price
                    :amount="$cheapestFinish['price']"
                    :unit="$cheapestFinish['unit']"
                    :currency="$pricing['currency']"
                    :prefix="$pricing['from_prefix']"
                    :from="$pricing['from']"
                    class="font-display text-lg font-semibold whitespace-nowrap text-white"
                    unit-class="font-sans text-sm font-normal text-white/55"
                />
                <span aria-hidden="true" class="text-white/25">·</span>
                <span>{{ $hero['price_note'] }}</span>
            </p>
        </div>

        <div
            data-hero-slideshow
            tabindex="0"
            aria-roledescription="{{ $content['ui']['slideshow'] }}"
            aria-label="{{ $content['ui']['slideshow_label'] }}"
            style="--slide-duration: 6s"
            class="order-first focus:outline-none lg:order-last lg:col-span-5"
        >
            <div class="relative aspect-[16/10] overflow-hidden rounded-2xl bg-white/5 ring-1 ring-white/10 lg:aspect-[4/5] lg:max-h-[calc(100svh-12rem)] lg:w-full">
                @foreach ($hero['slides'] as $i => $slide)
                    <figure
                        data-slide
                        data-caption="{{ $slide['caption'] }}"
                        aria-hidden="{{ $i === 0 ? 'false' : 'true' }}"
                        class="absolute inset-0 m-0 transition-opacity duration-1000 ease-out {{ $i === 0 ? 'is-active' : 'opacity-0' }}"
                    >
                        <x-photo
                            :name="$slide['photo']"
                            :photo="$content['photos'][$slide['photo']]"
                            sizes="(min-width: 1024px) 32rem, 100vw"
                            :loading="$i === 0 ? 'eager' : 'lazy'"
                            :fetchpriority="$i === 0 ? 'high' : 'auto'"
                            class="h-full w-full object-cover object-[50%_40%]"
                        />
                    </figure>
                @endforeach

                <div aria-hidden="true" class="absolute inset-x-0 bottom-0 h-2/5 bg-linear-to-t from-ink/80 to-transparent"></div>
                <p data-slide-caption class="absolute inset-x-0 bottom-0 px-4 pb-3.5 text-sm font-medium text-white sm:px-5 sm:pb-4">
                    {{ $hero['slides'][0]['caption'] }}
                </p>
            </div>

            <div class="mt-4 flex items-center gap-4">
                <p class="flex flex-1 items-center gap-3 text-sm text-white/60">
                    <span data-slide-counter class="font-display text-base text-white tabular-nums">01</span>
                    <span aria-hidden="true" class="h-px w-6 shrink-0 bg-white/30"></span>
                    <span class="tabular-nums">{{ str_pad((string) count($hero['slides']), 2, '0', STR_PAD_LEFT) }}</span>
                </p>

                <div class="flex shrink-0 items-center gap-1.5">
                    @foreach ($hero['slides'] as $i => $slide)
                        <button
                            type="button"
                            data-slide-thumb
                            data-index="{{ $i }}"
                            aria-label="{{ $content['ui']['slide'] }} {{ $i + 1 }}: {{ $slide['caption'] }}"
                            aria-current="{{ $i === 0 ? 'true' : 'false' }}"
                            class="relative h-6 w-6 transition-opacity focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white sm:w-9 {{ $i === 0 ? 'opacity-100' : 'opacity-55 hover:opacity-90' }}"
                        >
                            <span class="absolute inset-x-0 top-1/2 h-0.5 -translate-y-1/2 overflow-hidden rounded-full bg-white/30">
                                <span class="thumb-progress absolute inset-y-0 left-0 bg-jade"></span>
                            </span>
                        </button>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
