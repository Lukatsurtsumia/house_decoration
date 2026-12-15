@props(['content'])

@php
    $hero = $content['hero'];
    $pricing = $content['pricing'];
    $cheapestFinish = collect($pricing['finishes'])->sortBy('price')->first();
    $slideCount = str_pad((string) count($hero['slides']), 2, '0', STR_PAD_LEFT);
@endphp

{{--
    Split hero: the promise on the left, our own work on the right. The photos are portrait shots of
    real jobs, so they sit in a tall frame instead of being stretched across the screen. On phones the
    photo comes first, the heading right under it. Everything about the slideshow (progress, caption,
    counter) lives inside the photo, so the text column stays calm.
--}}
<section id="home" class="relative isolate overflow-hidden bg-ink text-white">
    <div aria-hidden="true" class="pointer-events-none absolute -top-56 right-[-12rem] -z-10 size-[44rem] rounded-full bg-jade/10 blur-3xl"></div>

    <div class="mx-auto grid max-w-7xl grid-cols-1 items-center gap-7 px-4 pt-4 pb-10 sm:gap-10 sm:px-6 sm:pt-8 sm:pb-14 lg:min-h-[calc(100svh-4rem)] lg:grid-cols-12 lg:gap-12 lg:px-8 lg:py-16">
        <div data-reveal class="lg:col-span-7">
            {{-- The label belongs to the heading, so the main heading names what we do ("გასაჭიმი ჭერები"). --}}
            <h1>
                <span class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-1 text-xs font-semibold ring-1 ring-white/15">
                    <span class="size-1.5 rounded-full bg-jade"></span>
                    {{ $hero['eyebrow'] }}
                </span>
                <span class="mt-4 block font-display text-[1.75rem] leading-[1.2] font-semibold sm:mt-5 sm:text-5xl sm:leading-[1.15] lg:text-[3.5rem]">
                    {{ $hero['title'] }}
                    <span class="block text-jade-100">{{ $hero['title_accent'] }}</span>
                </span>
            </h1>

            <p class="mt-4 max-w-xl text-[0.9375rem] leading-7 text-white/70 sm:mt-5 sm:text-lg sm:leading-relaxed">
                {{ $hero['description'] }}
            </p>

            <div class="mt-7 flex flex-col gap-2 sm:mt-8 sm:flex-row sm:gap-3">
                <a
                    href="#calculator"
                    class="group inline-flex items-center justify-center gap-2 rounded-lg bg-jade px-6 py-3.5 font-semibold text-white shadow-lg shadow-jade/20 transition-colors hover:bg-jade-700"
                >
                    {{ $hero['primary_cta'] }}
                    <x-icon name="arrow-right" class="size-4 transition-transform group-hover:translate-x-0.5" />
                </a>
                {{-- On phones a quiet link under the main button; from sm up an outlined button beside it. --}}
                <a
                    href="#projects"
                    class="group inline-flex items-center justify-center gap-2 rounded-lg px-6 py-3 text-sm font-semibold text-white/85 transition-colors hover:text-white sm:py-3.5 sm:text-base sm:text-white sm:ring-1 sm:ring-white/25 sm:hover:bg-white/10"
                >
                    {{ $hero['secondary_cta'] }}
                    <x-icon name="arrow-right" class="size-4 transition-transform group-hover:translate-x-0.5 sm:hidden" />
                </a>
            </div>

            <dl class="mt-6 grid max-w-md grid-cols-2 divide-x divide-white/10 border-t border-white/10 pt-5 sm:mt-10">
                <div class="pr-4">
                    <dt class="text-xs text-white/50">{{ $hero['price_label'] }}</dt>
                    <dd class="mt-1">
                        <x-price
                            :amount="$cheapestFinish['price']"
                            :unit="$cheapestFinish['unit']"
                            :currency="$pricing['currency']"
                            :prefix="$pricing['from_prefix']"
                            :from="$pricing['from']"
                            class="font-display text-lg font-semibold whitespace-nowrap text-white"
                            unit-class="font-sans text-sm font-normal text-white/50"
                        />
                    </dd>
                </div>
                <div class="pl-4 sm:pl-6">
                    <dt class="text-xs text-white/50">{{ $hero['measure_label'] }}</dt>
                    <dd class="mt-1 font-display text-lg font-semibold text-white">{{ $hero['measure_value'] }}</dd>
                </div>
            </dl>
        </div>

        <div
            data-hero-slideshow
            tabindex="0"
            aria-roledescription="{{ $content['ui']['slideshow'] }}"
            aria-label="{{ $content['ui']['slideshow_label'] }}"
            style="--slide-duration: 6s"
            class="order-first rounded-2xl focus:outline-none focus-visible:ring-2 focus-visible:ring-white lg:order-last lg:col-span-5"
        >
            <div class="relative aspect-[4/3] overflow-hidden rounded-2xl bg-white/5 sm:aspect-[16/10] ring-1 ring-white/10 lg:aspect-[4/5] lg:max-h-[calc(100svh-12rem)] lg:w-full">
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

                <div aria-hidden="true" class="absolute inset-x-0 top-0 h-1/4 bg-linear-to-b from-ink/45 to-transparent"></div>
                <div aria-hidden="true" class="absolute inset-x-0 bottom-0 h-1/2 bg-linear-to-t from-ink/85 to-transparent"></div>

                {{-- Progress bars across the top of the photo; each one is also a button to that photo. --}}
                <div class="absolute inset-x-3 top-2 flex gap-1.5 sm:inset-x-4 sm:top-3">
                    @foreach ($hero['slides'] as $i => $slide)
                        <button
                            type="button"
                            data-slide-thumb
                            data-index="{{ $i }}"
                            aria-label="{{ $content['ui']['slide'] }} {{ $i + 1 }}: {{ $slide['caption'] }}"
                            aria-current="{{ $i === 0 ? 'true' : 'false' }}"
                            class="relative h-5 flex-1 transition-opacity focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white {{ $i === 0 ? 'opacity-100' : 'opacity-55 hover:opacity-90' }}"
                        >
                            <span class="absolute inset-x-0 top-1/2 h-[3px] -translate-y-1/2 overflow-hidden rounded-full bg-white/35">
                                <span class="thumb-progress absolute inset-y-0 left-0 bg-white"></span>
                            </span>
                        </button>
                    @endforeach
                </div>

                <div class="absolute inset-x-0 bottom-0 flex items-end justify-between gap-4 px-4 pb-3.5 sm:px-5 sm:pb-4">
                    <p data-slide-caption class="min-w-0 text-sm font-medium text-white">
                        {{ $hero['slides'][0]['caption'] }}
                    </p>
                    <p class="shrink-0 text-xs text-white/60 tabular-nums">
                        <span data-slide-counter class="font-semibold text-white">01</span> / {{ $slideCount }}
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>
