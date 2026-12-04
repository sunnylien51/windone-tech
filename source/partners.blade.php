---
title: 合作夥伴
description: 合作夥伴
---
@extends('_layouts.main')

{{-- is-inner：讓 site-main clip 住 page-banner 底圖，不撐出 footer 外 --}}
@section('bodyClass', 'bg-bg is-inner')

@section('body')
    @php
        $partnersPage = $page->asArray($page->partnersPage ?? []);
        $banner = $page->asArray($partnersPage['banner'] ?? []);
        $partnerLogos = $page->asArray($page->partnerLogos ?? []);
    @endphp

    @include('_components.page-banner', [
        'title' => $banner['title'] ?? 'PARTNERS',
        'crumbs' => $page->asArray($banner['crumbs'] ?? [['name' => '合作夥伴']]),
        'subtitle' => $banner['subtitle'] ?? null,
    ])

    @if (count($partnerLogos) > 0)
        <div class="layout-grid flex-col gap-14 md:gap-16 lg:gap-20 pt-14 md:pt-16 lg:pt-20 pb-20 md:pb-24 lg:pb-28">
            {{-- ----------------------------------------------------------------------
                 ★ SECTION · Partners logos - 合作夥伴 logo
                 ---------------------------------------------------------------------- --}}
            <section
                id="partners-logos"
                class="w-full"
                aria-label="合作夥伴"
            >
                <ul class="partner-grid w-full" aria-label="合作夥伴名單" data-aos="fade-up">
                    @foreach ($partnerLogos as $logo)
                        @php
                            $logoImage = $logo['image'] ?? '';
                            $logoName = $logo['name'] ?? 'Partner';
                            $logoLink = $logo['link'] ?? '';
                        @endphp
                        <li>
                            @if ($logoLink !== '')
                                <a
                                    href="{{ $logoLink }}"
                                    class="partner-grid-item"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    aria-label="前往{{ $logoName }}官方網站"
                                >
                                    <span class="partner-grid-logo">
                                        <img
                                            src="{{ $logoImage }}"
                                            alt="{{ $logoName }}"
                                            width="200"
                                            height="80"
                                            loading="lazy"
                                            decoding="async"
                                        >
                                    </span>
                                </a>
                            @else
                                <div class="partner-grid-item">
                                    <div class="partner-grid-logo">
                                        <img
                                            src="{{ $logoImage }}"
                                            alt="{{ $logoName }}"
                                            width="200"
                                            height="80"
                                            loading="lazy"
                                            decoding="async"
                                        >
                                    </div>
                                </div>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </section>

            {{-- 分隔線（外層框架）：間距由 layout-grid 的 gap 提供 --}}
            <div class="relative w-full h-px bg-gray2/50" aria-hidden="true"></div>

            {{-- ======================================================================
                 ★ 編輯器範本 START｜【合作據點範本編修】
                 HTML 範本，提供編輯器修改（英文大標、說明文字、據點分布圖、台灣／海外卡片）
                 ====================================================================== --}}
            <section
                class="w-full flex flex-col items-center gap-10 md:gap-12 lg:gap-14"
                aria-label="合作據點分布"
                data-aos="fade-up"
            >
                <div class="w-full flex flex-col items-center gap-4 text-center">
                    <h2 class="w-full text-eh1 text-gray5">Rooted in Taiwan,<br>Expanding Globally</h2>
                    <p class="w-full max-w-[560px] text-cb2 text-gray3">與欣興、景碩、南亞、AT&amp;S 等業界領導品牌長期合作，橫跨亞洲與歐洲。</p>
                </div>

                <img
                    class="w-full h-auto rounded-[20px] md:rounded-[40px]"
                    src="/images/map_stage.png"
                    alt="合作據點分布圖"
                    width="1920"
                    height="720"
                    loading="lazy"
                    decoding="async"
                >

                <div class="w-full flex flex-col lg:flex-row gap-6 md:gap-8 lg:gap-12">
                    {{-- 台灣廠區 --}}
                    <article class="w-full lg:flex-1 min-w-0 px-6 md:px-10 py-8 md:py-10 bg-white/70 rounded-[20px] flex flex-col items-start gap-4">
                        <div class="w-full flex items-center gap-2">
                            <img
                                class="size-6 shrink-0"
                                src="/images/map-pin-2-fill.svg"
                                alt=""
                                width="24"
                                height="24"
                                aria-hidden="true"
                            >
                            <h3 class="text-ch4 text-gray5">台灣廠區</h3>
                        </div>
                        <dl class="w-full flex flex-col">
                            <div class="w-full py-3 border-b border-gray1 last:border-b-0 flex items-start gap-6">
                                <dt class="w-20 shrink-0 text-cb2 font-bold text-gray5">欣興</dt>
                                <dd class="flex-1 min-w-0 text-cb2 text-gray3">台灣各廠區（山鶯、楊梅、新豐、光復）</dd>
                            </div>
                            <div class="w-full py-3 border-b border-gray1 last:border-b-0 flex items-start gap-6">
                                <dt class="w-20 shrink-0 text-cb2 font-bold text-gray5">景碩</dt>
                                <dd class="flex-1 min-w-0 text-cb2 text-gray3">新豐、幼獅</dd>
                            </div>
                            <div class="w-full py-3 border-b border-gray1 last:border-b-0 flex items-start gap-6">
                                <dt class="w-20 shrink-0 text-cb2 font-bold text-gray5">南亞</dt>
                                <dd class="flex-1 min-w-0 text-cb2 text-gray3">樹林、桃園</dd>
                            </div>
                            <div class="w-full py-3 border-b border-gray1 last:border-b-0 flex items-start gap-6">
                                <dt class="w-20 shrink-0 text-cb2 font-bold text-gray5">佰鼎</dt>
                                <dd class="flex-1 min-w-0 text-cb2 text-gray3">高雄</dd>
                            </div>
                        </dl>
                    </article>

                    {{-- 海外據點 --}}
                    <article class="w-full lg:flex-1 min-w-0 px-6 md:px-10 py-8 md:py-10 bg-white/70 rounded-[20px] flex flex-col items-start gap-4">
                        <div class="w-full flex items-center gap-2">
                            <img
                                class="size-6 shrink-0"
                                src="/images/map-pin-2-fill.svg"
                                alt=""
                                width="24"
                                height="24"
                                aria-hidden="true"
                            >
                            <h3 class="text-ch4 text-gray5">海外據點</h3>
                        </div>
                        <dl class="w-full flex flex-col">
                            <div class="w-full py-3 border-b border-gray1 last:border-b-0 flex items-start gap-6">
                                <dt class="w-20 shrink-0 text-cb2 font-bold text-gray5">欣興</dt>
                                <dd class="flex-1 min-w-0 text-cb2 text-gray3">中國 蘇州</dd>
                            </div>
                            <div class="w-full py-3 border-b border-gray1 last:border-b-0 flex items-start gap-6">
                                <dt class="w-20 shrink-0 text-cb2 font-bold text-gray5">興森</dt>
                                <dd class="flex-1 min-w-0 text-cb2 text-gray3">中國 廣州</dd>
                            </div>
                            <div class="w-full py-3 border-b border-gray1 last:border-b-0 flex items-start gap-6">
                                <dt class="w-20 shrink-0 text-cb2 font-bold text-gray5">AT&amp;S</dt>
                                <dd class="flex-1 min-w-0 text-cb2 text-gray3">中國 重慶、馬來西亞、奧地利</dd>
                            </div>
                        </dl>
                    </article>
                </div>
            </section>
            {{-- ======================================================================
                 ★ 編輯器範本 END｜【合作據點範本編修】
                 ====================================================================== --}}
        </div>
    @endif
@endsection
