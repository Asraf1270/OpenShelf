@extends('layouts.app')

@push('styles')
<style>
    .tutorials-hub {
        --t-primary: #2C3E50;
        --t-secondary: #4C9F8A;
        --t-secondary-soft: rgba(76, 159, 138, 0.12);
        --t-surface: var(--bg-card, #ffffff);
        --t-bg: var(--bg, #f8fafc);
        --t-text: var(--text, #1e293b);
        --t-muted: var(--text-secondary, #64748b);
        --t-border: var(--border, #e2e8f0);
        max-width: 1080px;
        margin: 0 auto;
        padding: 2.5rem 1.25rem 4.5rem;
    }

    [data-theme="dark"] .tutorials-hub {
        --t-primary: #f8fafc;
        --t-surface: #1e293b;
        --t-bg: #0f172a;
        --t-text: #f1f5f9;
        --t-muted: #94a3b8;
        --t-border: #334155;
    }

    .tutorials-hero {
        text-align: center;
        max-width: 720px;
        margin: 0 auto 3rem;
    }

    .tutorials-kicker {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        padding: 0.4rem 0.9rem;
        border-radius: 999px;
        background: var(--t-secondary-soft);
        color: var(--t-secondary);
        font-size: 0.8rem;
        font-weight: 700;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        margin-bottom: 1rem;
    }

    .tutorials-hero h1 {
        margin: 0 0 0.85rem;
        font-size: clamp(2rem, 4.5vw, 3rem);
        font-weight: 800;
        letter-spacing: -0.03em;
        line-height: 1.12;
        color: var(--t-primary);
    }

    .tutorials-hero p {
        margin: 0;
        font-size: 1.08rem;
        line-height: 1.65;
        color: var(--t-muted);
    }

    .tutorials-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(290px, 1fr));
        gap: 1.5rem;
    }

    .tutorial-card {
        display: flex;
        flex-direction: column;
        background: var(--t-surface);
        border: 1px solid var(--t-border);
        border-radius: 1.35rem;
        overflow: hidden;
        box-shadow: var(--shadow-sm);
        transition: transform 0.22s ease, box-shadow 0.22s ease, border-color 0.22s ease;
    }

    .tutorial-card.is-active:hover {
        transform: translateY(-4px);
        box-shadow: var(--shadow-lg);
        border-color: var(--t-secondary);
    }

    .tutorial-card.is-upcoming {
        opacity: 0.78;
    }

    .tutorial-card-preview {
        position: relative;
        height: 210px;
        background: linear-gradient(135deg, rgba(44, 62, 80, 0.06), rgba(76, 159, 138, 0.14));
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 1rem;
        overflow: hidden;
        border-bottom: 1px solid var(--t-border);
    }

    .tutorial-card-preview img {
        height: 185px;
        width: auto;
        border-radius: 0.9rem;
        border: 3px solid #1e293b;
        box-shadow: 0 12px 24px rgba(15, 23, 42, 0.18);
        object-fit: cover;
    }

    .tutorial-card-badge {
        position: absolute;
        top: 0.9rem;
        right: 0.9rem;
        padding: 0.3rem 0.7rem;
        border-radius: 999px;
        font-size: 0.72rem;
        font-weight: 700;
        background: #10b981;
        color: #ffffff;
    }

    .tutorial-card.is-upcoming .tutorial-card-badge {
        background: #64748b;
    }

    .tutorial-card-body {
        display: flex;
        flex-direction: column;
        flex: 1;
        padding: 1.4rem;
        gap: 0.75rem;
    }

    .tutorial-card-meta {
        display: flex;
        align-items: center;
        gap: 0.85rem;
        font-size: 0.8rem;
        font-weight: 600;
        color: var(--t-secondary);
    }

    .tutorial-card-body h2 {
        margin: 0;
        font-size: 1.2rem;
        font-weight: 800;
        line-height: 1.3;
        color: var(--t-text);
    }

    .tutorial-card-body p {
        margin: 0;
        font-size: 0.94rem;
        line-height: 1.6;
        color: var(--t-muted);
        flex: 1;
    }

    .tutorial-card-action {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        margin-top: 0.4rem;
        padding: 0.75rem 1.1rem;
        border-radius: 0.85rem;
        font-size: 0.92rem;
        font-weight: 700;
        text-decoration: none;
        background: linear-gradient(135deg, #2C3E50 0%, #4C9F8A 100%);
        color: #ffffff;
        transition: opacity 0.2s ease, transform 0.2s ease;
    }

    .tutorial-card-action:hover {
        opacity: 0.95;
        transform: translateY(-1px);
    }

    .tutorial-card-disabled {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        margin-top: 0.4rem;
        padding: 0.75rem 1.1rem;
        border-radius: 0.85rem;
        font-size: 0.9rem;
        font-weight: 600;
        background: var(--t-bg);
        border: 1px dashed var(--t-border);
        color: var(--t-muted);
    }
</style>
@endpush

@section('content')
<div class="tutorials-hub">
    <div class="tutorials-hero">
        <span class="tutorials-kicker"><i class="fas fa-compass"></i> How to Use OpenShelf</span>
        <h1>Visual Step-by-Step Guides</h1>
        <p>Learn how to borrow books, connect with book owners, and share your own shelf with the campus community in just a few taps.</p>
    </div>

    <div class="tutorials-grid">
        @foreach ($tutorials as $tutorial)
            <article class="tutorial-card {{ $tutorial['active'] ? 'is-active' : 'is-upcoming' }}">
                <div class="tutorial-card-preview">
                    <img src="{{ asset($tutorial['preview']) }}" alt="{{ $tutorial['title'] }}" loading="lazy">
                    <span class="tutorial-card-badge">{{ $tutorial['badge'] }}</span>
                </div>
                <div class="tutorial-card-body">
                    <div class="tutorial-card-meta">
                        <span><i class="{{ $tutorial['icon'] }}"></i> {{ $tutorial['steps_count'] }} Steps</span>
                        <span><i class="far fa-clock"></i> {{ $tutorial['duration'] }}</span>
                    </div>
                    <h2>{{ $tutorial['title'] }}</h2>
                    <p>{{ $tutorial['subtitle'] }}</p>

                    @if ($tutorial['active'] && $tutorial['route'])
                        <a href="{{ $tutorial['route'] }}" class="tutorial-card-action">
                            Start Guide <i class="fas fa-arrow-right"></i>
                        </a>
                    @else
                        <span class="tutorial-card-disabled">
                            <i class="fas fa-hourglass-half"></i> Guide coming soon
                        </span>
                    @endif
                </div>
            </article>
        @endforeach
    </div>
</div>
@endsection
