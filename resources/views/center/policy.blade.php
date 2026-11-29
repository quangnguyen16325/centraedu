@extends('center.frontend_master')
@section('title', $policy->title . ' — ' . setting('center.name', 'Centra Edu'))
@section('meta_desc', $typeLabel . ' của ' . setting('center.name', 'Centra Edu'))

@section('styles')
<style>
    .policy-page { padding: 40px 0 64px; }
    .policy-card { max-width: 880px; margin: 0 auto; background: #fff; border: 1px solid var(--border); border-radius: var(--radius-lg); padding: 40px 48px; }
    .policy-card h1 { font-size: 28px; font-weight: 800; color: var(--text); margin-bottom: 8px; letter-spacing: -0.5px; }
    .policy-meta { font-size: 13px; color: var(--text-light); margin-bottom: 28px; padding-bottom: 20px; border-bottom: 1px solid var(--border); }
    .policy-content { font-size: 15px; line-height: 1.8; color: var(--text); overflow-wrap: anywhere; }
    .policy-content h2, .policy-content h3, .policy-content h4 { font-weight: 700; margin: 24px 0 10px; }
    .policy-content p { margin: 0 0 12px; }
    .policy-content ul, .policy-content ol { margin: 0 0 12px; padding-left: 24px; }
    .policy-content li { margin-bottom: 6px; }
    .policy-content a { color: var(--primary); text-decoration: underline; }
    .policy-content img { max-width: 100%; height: auto; }
    .policy-content table { width: 100%; border-collapse: collapse; margin-bottom: 12px; display: block; overflow-x: auto; }
    .policy-content td, .policy-content th { border: 1px solid var(--border); padding: 8px 10px; }
    @media (max-width: 640px) {
        .policy-page { padding: 20px 0 40px; }
        .policy-card { padding: 24px 16px; border-radius: var(--radius); }
        .policy-card h1 { font-size: 22px; }
    }
</style>
@endsection

@section('content')
<section class="policy-page">
    <div class="container-ud">
        <article class="policy-card">
            <h1>{{ $policy->title }}</h1>
            <div class="policy-meta">{{ $typeLabel }} · Cập nhật lần cuối: {{ $updatedAtLabel }}</div>
            <div class="policy-content">{!! $contentHtml !!}</div>
        </article>
    </div>
</section>
@endsection
