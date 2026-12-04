@extends('_layouts.main')

{{-- is-inner：與其他內頁一致；本頁不用 page-banner，改以產品舞台開場 --}}
@section('bodyClass', 'bg-bg is-inner')

@section('body')
@php
    $slug = $page->getFilename();
    $product = $page->productBySlug($slug);
    $categoryTitle = is_array($product) ? ($product['categoryTitle'] ?? '') : '';
    $title = is_array($product) ? ($product['title'] ?? ($page->title ?? '')) : ($page->title ?? '');
    $lead = is_array($product) ? ($product['body'] ?? '') : '';
    $specRows = is_array($product) ? $page->asArray($product['specs'] ?? []) : [];

    // 內頁多圖：優先 images[]；沒有則退回單張 image
    $galleryImages = [];
    if (is_array($product)) {
        foreach ($page->asArray($product['images'] ?? []) as $gallerySrc) {
            $gallerySrc = trim((string) $gallerySrc);
            if ($gallerySrc !== '') {
                $galleryImages[] = $gallerySrc;
            }
        }
        if (count($galleryImages) === 0) {
            $fallbackImage = trim((string) ($product['image'] ?? ''));
            if ($fallbackImage !== '') {
                $galleryImages[] = $fallbackImage;
            }
        }
    }
    if (count($galleryImages) === 0) {
        $galleryImages[] = '/images/product1.webp';
    }
    $image = $galleryImages[0];
    $showGalleryPager = count($galleryImages) > 1;
@endphp

@if (!$product)
    <div class="layout-grid flex-col pt-32 pb-20">
        <p class="text-cb2 text-gray3">找不到此產品。</p>
        <a href="/products/" class="btn-dark mt-8">
            <span class="btn-dark-icon" aria-hidden="true">
                <i data-lucide="arrow-right"></i>
            </span>
            <span class="text-cb2 text-white">回產品介紹</span>
        </a>
    </div>
@else
    {{-- ----------------------------------------------------------------------
         ★ SECTION · Product stage - 產品舞台
         ---------------------------------------------------------------------- --}}
    <section
        id="product-stage"
        class="product-stage relative w-full overflow-x-clip"
        aria-label="{{ $title }}"
    >
        <img
            class="page-banner-bg"
            src="/images/bg_banner.webp"
            alt=""
            width="1920"
            height="1920"
            aria-hidden="true"
            decoding="async"
        >

        <div class="layout-grid relative z-10 flex-col pt-32 md:pt-40 lg:pt-44 pb-20 md:pb-24 lg:pb-28">
            {{-- 首屏不加 AOS：避免 CDN／JS 未就緒時整區卡在 opacity:0 看起來空白 --}}
            <nav
                aria-label="麵包屑"
                class="breadcrumb-pill"
            >
                <a
                    href="/"
                    class="breadcrumb-pill-item border-r border-gray1 text-eb3 text-gray3 transition-colors hover:text-main1"
                >WINDONE</a>
                <a
                    href="/products/"
                    class="breadcrumb-pill-item border-r border-gray1 font-content text-[13px] text-gray3 tracking-wider transition-colors hover:text-main1"
                >產品介紹</a>
                <span class="breadcrumb-pill-item font-content text-[13px] tracking-wider text-gray5">{{ $title }}</span>
            </nav>

            <div class="product-stage-grid w-full mt-10 md:mt-12 lg:mt-14">
                <div class="product-stage-copy flex flex-col items-start gap-6 md:gap-8">
                    <div class="w-full flex flex-col items-start gap-3">
                        
                        @if ($categoryTitle !== '')
                            <p class="text-cb3 text-main2">{{ $categoryTitle }}</p>
                        @endif
                        <span class="accent-bar" aria-hidden="true"></span>
                        <h1 class="w-full text-ch3 text-gray5">{{ $title }}</h1>
                        @if ($lead !== '')
                            <p class="w-full max-w-[520px] text-cb2 text-gray3">{{ $lead }}</p>
                        @endif
                    </div>

                    @if (count($specRows) > 0)
                        {{-- 規格重點：緊接簡介下方 --}}
                        <div class="w-full flex flex-col items-start gap-4" aria-label="規格重點">
                            <h2 class="text-ch5 text-gray5">規格重點</h2>
                            <dl class="w-full flex flex-col border-t border-gray2">
                                @foreach ($specRows as $spec)
                                    @php
                                        $specLabel = $spec['label'] ?? '';
                                        $specValue = $spec['value'] ?? '';
                                    @endphp
                                    @if ($specLabel === '')
                                        @continue
                                    @endif
                                    <div class="product-spec-row w-full py-4 border-b border-gray2 flex flex-col md:flex-row md:items-baseline gap-1 md:gap-6">
                                        <dt class="product-spec-label text-cb3 text-gray3 md:w-28 lg:w-32 shrink-0">{{ $specLabel }}</dt>
                                        <dd class="product-spec-value text-cb2 text-gray5 flex-1 m-0">{{ $specValue }}</dd>
                                    </div>
                                @endforeach
                            </dl>
                        </div>
                    @endif

                    <a href="/products/" class="btn-dark">
                        <span class="btn-dark-icon" aria-hidden="true">
                            <i data-lucide="arrow-right"></i>
                        </span>
                        <span class="text-eb2 text-white">Back to list</span>
                    </a>
                </div>

                <div class="product-stage-visual relative w-full flex flex-col items-start gap-6 md:gap-8">
                    <div class="relative w-full">
                        <div class="product-stage-shadow-tilt" aria-hidden="true">
                            <div class="product-stage-shadow">
                                <img
                                    id="product-gallery-shadow"
                                    src="{{ $image }}"
                                    alt=""
                                    class="product-stage-shadow-img"
                                    decoding="async"
                                >
                            </div>
                        </div>
                        <div class="product-stage-float relative w-full">
                            <div class="product-stage-tilt w-full">
                                <div
                                    id="product-gallery"
                                    class="swiper product-gallery w-full"
                                    data-lenis-prevent
                                    aria-label="{{ $title }} 產品圖片"
                                >
                                    <div class="swiper-wrapper">
                                        @foreach ($galleryImages as $gallerySrc)
                                            <div class="swiper-slide flex items-center justify-center">
                                                <img
                                                    src="{{ $gallerySrc }}"
                                                    alt="{{ $title }}{{ $showGalleryPager ? '（' . $loop->iteration . '/' . $loop->count . '）' : '' }}"
                                                    class="product-stage-img w-full h-auto object-contain"
                                                    width="420"
                                                    height="420"
                                                    @if ($loop->first) fetchpriority="high" @else loading="lazy" @endif
                                                    decoding="async"
                                                >
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    @if ($showGalleryPager)
                        <div class="pager product-pager" role="group" aria-label="產品圖片頁數">
                            <p class="pager-label tabular-nums" aria-live="polite">
                                <span id="product-gallery-current">01</span> / <span id="product-gallery-total">{{ str_pad((string) count($galleryImages), 2, '0', STR_PAD_LEFT) }}</span>
                            </p>
                            <div id="product-gallery-dots" class="pager-dots" role="tablist" aria-label="選擇產品圖片"></div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>
@endif
@endsection
