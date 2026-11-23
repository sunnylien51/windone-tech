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
        <div class="layout-grid flex-col pt-14 md:pt-16 lg:pt-20 pb-20 md:pb-24 lg:pb-28">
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
                                            alt=""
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
        </div>
    @endif
@endsection
