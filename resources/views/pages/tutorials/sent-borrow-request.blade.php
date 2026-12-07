@extends('layouts.app')

@push('styles')
<style>
    .tutorial-page {
        --tut-primary: #2C3E50;
        --tut-secondary: #4C9F8A;
        --tut-secondary-dark: #3a7b6b;
        --tut-secondary-soft: rgba(76, 159, 138, 0.12);
        --tut-surface: var(--bg-card, #ffffff);
        --tut-bg: var(--bg, #f8fafc);
        --tut-text: var(--text, #1e293b);
        --tut-muted: var(--text-secondary, #64748b);
        --tut-border: var(--border, #e2e8f0);
        max-width: 1120px;
        margin: 0 auto;
        padding: 1.5rem 1.25rem 4.5rem;
    }

    [data-theme="dark"] .tutorial-page {
        --tut-primary: #f8fafc;
        --tut-surface: #1e293b;
        --tut-bg: #0f172a;
        --tut-text: #f1f5f9;
        --tut-muted: #94a3b8;
        --tut-border: #334155;
    }

    /* Top utility bar & Breadcrumb */
    .tut-topbar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        margin-bottom: 1.75rem;
    }

    .tut-breadcrumb {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.45rem;
        font-size: 0.86rem;
        color: var(--tut-muted);
    }

    .tut-breadcrumb a {
        color: var(--tut-muted);
        text-decoration: none;
        font-weight: 600;
        transition: color 0.18s ease;
    }

    .tut-breadcrumb a:hover {
        color: var(--tut-secondary);
    }

    .tut-breadcrumb .current {
        color: var(--tut-text);
        font-weight: 700;
    }

    .tut-edit-toggle {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        padding: 0.48rem 0.9rem;
        border-radius: 999px;
        border: 1px solid var(--tut-border);
        background: var(--tut-surface);
        color: var(--tut-text);
        font-size: 0.82rem;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.2s ease;
        box-shadow: var(--shadow-sm);
    }

    .tut-edit-toggle:hover {
        border-color: var(--tut-secondary);
        color: var(--tut-secondary);
    }

    .tut-edit-toggle.is-active {
        background: var(--tut-secondary);
        border-color: var(--tut-secondary);
        color: #ffffff;
    }

    /* Hero */
    .tut-hero {
        position: relative;
        background: var(--tut-surface);
        border: 1px solid var(--tut-border);
        border-radius: 1.5rem;
        padding: 2.25rem 1.75rem;
        margin-bottom: 2rem;
        box-shadow: var(--shadow-md);
        overflow: hidden;
    }

    .tut-hero::before {
        content: '';
        position: absolute;
        inset: 0 0 auto 0;
        height: 4px;
        background: linear-gradient(90deg, #2C3E50 0%, #4C9F8A 60%, #10b981 100%);
    }

    .tut-hero-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        padding: 0.35rem 0.85rem;
        border-radius: 999px;
        background: var(--tut-secondary-soft);
        color: var(--tut-secondary);
        font-size: 0.78rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-bottom: 0.9rem;
    }

    .tut-hero h1 {
        margin: 0 0 0.75rem;
        font-size: clamp(1.75rem, 4vw, 2.65rem);
        font-weight: 800;
        letter-spacing: -0.03em;
        line-height: 1.15;
        color: var(--tut-primary);
    }

    .tut-hero-lead {
        margin: 0 0 1.5rem;
        max-width: 740px;
        font-size: 1.03rem;
        line-height: 1.65;
        color: var(--tut-muted);
    }

    /* Step Journey Nav */
    .tut-journey {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.5rem;
    }

    .tut-journey-pill {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        padding: 0.5rem 0.85rem;
        border-radius: 0.85rem;
        background: var(--tut-bg);
        border: 1px solid var(--tut-border);
        color: var(--tut-text);
        text-decoration: none;
        font-size: 0.83rem;
        font-weight: 700;
        transition: all 0.2s ease;
    }

    .tut-journey-pill:hover {
        border-color: var(--tut-secondary);
        color: var(--tut-secondary);
        transform: translateY(-1px);
    }

    .tut-journey-num {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 20px;
        height: 20px;
        border-radius: 999px;
        background: var(--tut-secondary);
        color: #ffffff;
        font-size: 0.72rem;
        font-weight: 800;
    }

    .tut-journey-arrow {
        color: var(--tut-muted);
        font-size: 0.75rem;
        opacity: 0.7;
    }

    /* Arrow Studio Editor Panel */
    .arrow-studio {
        display: none;
        position: sticky;
        top: 4.5rem;
        z-index: 45;
        background: var(--tut-surface);
        border: 2px solid var(--tut-secondary);
        border-radius: 1.15rem;
        padding: 1rem 1.15rem;
        margin-bottom: 2rem;
        box-shadow: var(--shadow-lg);
    }

    .tutorial-page.is-editing .arrow-studio {
        display: block;
    }

    .arrow-studio-head {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        margin-bottom: 0.85rem;
        padding-bottom: 0.75rem;
        border-bottom: 1px solid var(--tut-border);
    }

    .arrow-studio-title {
        display: flex;
        align-items: center;
        gap: 0.55rem;
        font-weight: 800;
        font-size: 0.96rem;
        color: var(--tut-text);
    }

    .arrow-studio-title i {
        color: var(--tut-secondary);
    }

    .arrow-studio-hint {
        margin: 0;
        font-size: 0.82rem;
        color: var(--tut-muted);
    }

    .arrow-studio-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 0.45rem;
    }

    .studio-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        padding: 0.42rem 0.75rem;
        border-radius: 0.65rem;
        border: 1px solid var(--tut-border);
        background: var(--tut-bg);
        color: var(--tut-text);
        font-size: 0.78rem;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.16s ease;
    }

    .studio-btn:hover {
        border-color: var(--tut-secondary);
        color: var(--tut-secondary);
    }

    .studio-btn-primary {
        background: var(--tut-secondary);
        border-color: var(--tut-secondary);
        color: #ffffff;
    }

    .studio-btn-primary:hover {
        background: var(--tut-secondary-dark);
        color: #ffffff;
    }

    .studio-btn-danger {
        color: #ef4444;
        border-color: rgba(239, 68, 68, 0.3);
    }

    .studio-btn-danger:hover {
        background: rgba(239, 68, 68, 0.08);
        color: #dc2626;
    }

    .arrow-studio-controls {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        gap: 0.75rem;
        align-items: end;
    }

    .studio-field {
        display: flex;
        flex-direction: column;
        gap: 0.3rem;
    }

    .studio-field label {
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: var(--tut-muted);
    }

    .studio-input,
    .studio-select {
        width: 100%;
        padding: 0.45rem 0.65rem;
        border-radius: 0.6rem;
        border: 1px solid var(--tut-border);
        background: var(--tut-bg);
        color: var(--tut-text);
        font-size: 0.84rem;
    }

    .studio-colors {
        display: flex;
        align-items: center;
        gap: 0.35rem;
        flex-wrap: wrap;
    }

    .studio-swatch {
        width: 22px;
        height: 22px;
        border-radius: 999px;
        border: 2px solid transparent;
        cursor: pointer;
        padding: 0;
    }

    .studio-swatch.is-selected {
        border-color: var(--tut-text);
        transform: scale(1.12);
    }

    .studio-toast {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        font-size: 0.78rem;
        font-weight: 700;
        color: #10b981;
        margin-left: 0.4rem;
    }

    /* Step Cards */
    .tut-steps-list {
        display: flex;
        flex-direction: column;
        gap: 2.25rem;
    }

    .tut-step-card {
        display: grid;
        grid-template-columns: minmax(0, 1.15fr) minmax(260px, 310px);
        gap: 2rem;
        align-items: center;
        background: var(--tut-surface);
        border: 1px solid var(--tut-border);
        border-radius: 1.5rem;
        padding: 2rem;
        box-shadow: var(--shadow-md);
        scroll-margin-top: 5.5rem;
    }

    .tut-step-card.is-reversed .tut-step-content {
        order: 2;
    }

    .tut-step-card.is-reversed .tut-step-visual {
        order: 1;
    }

    .tut-step-header {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.6rem;
        margin-bottom: 0.9rem;
    }

    .tut-step-num {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        padding: 0.32rem 0.75rem;
        border-radius: 999px;
        background: linear-gradient(135deg, #2C3E50 0%, #4C9F8A 100%);
        color: #ffffff;
        font-size: 0.76rem;
        font-weight: 800;
        letter-spacing: 0.06em;
        text-transform: uppercase;
    }

    .tut-step-route {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        padding: 0.28rem 0.65rem;
        border-radius: 0.55rem;
        background: var(--tut-bg);
        border: 1px solid var(--tut-border);
        color: var(--tut-muted);
        font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
        font-size: 0.76rem;
        font-weight: 600;
    }

    .tut-step-content h2 {
        margin: 0 0 0.75rem;
        font-size: clamp(1.25rem, 2.5vw, 1.55rem);
        font-weight: 800;
        line-height: 1.25;
        color: var(--tut-primary);
    }

    .tut-step-summary {
        margin: 0 0 1.2rem;
        font-size: 0.98rem;
        line-height: 1.7;
        color: var(--tut-muted);
    }

    .tut-checklist {
        list-style: none;
        padding: 0;
        margin: 0 0 1.25rem;
        display: flex;
        flex-direction: column;
        gap: 0.65rem;
    }

    .tut-checklist li {
        display: flex;
        align-items: flex-start;
        gap: 0.65rem;
        font-size: 0.93rem;
        line-height: 1.55;
        color: var(--tut-text);
    }

    .tut-checklist li i {
        color: var(--tut-secondary);
        margin-top: 0.25rem;
        flex-shrink: 0;
    }

    .tut-step-footer {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.75rem;
    }

    .tut-cta-link {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        padding: 0.6rem 1rem;
        border-radius: 0.75rem;
        background: var(--tut-secondary-soft);
        color: var(--tut-secondary-dark);
        font-size: 0.86rem;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.2s ease;
    }

    [data-theme="dark"] .tut-cta-link {
        color: #6ee7b7;
    }

    .tut-cta-link:hover {
        background: var(--tut-secondary);
        color: #ffffff;
    }

    .tut-step-add-arrow {
        display: none;
    }

    .tutorial-page.is-editing .tut-step-add-arrow {
        display: inline-flex;
    }

    .tut-arrow-legend {
        display: flex;
        flex-wrap: wrap;
        gap: 0.45rem;
        margin-top: 0.9rem;
    }

    .tut-legend-chip {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        padding: 0.25rem 0.6rem;
        border-radius: 999px;
        border: 1px solid var(--tut-border);
        background: var(--tut-bg);
        font-size: 0.76rem;
        font-weight: 700;
        color: var(--tut-text);
    }

    .tutorial-page.is-editing .tut-legend-chip {
        cursor: pointer;
    }

    .tut-legend-chip.is-selected {
        border-color: var(--tut-secondary);
        box-shadow: 0 0 0 2px var(--tut-secondary-soft);
    }

    .tut-legend-dot {
        width: 8px;
        height: 8px;
        border-radius: 999px;
        flex-shrink: 0;
    }

    /* Mobile Phone Mockup & Annotation Canvas */
    .tut-step-visual {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 0.65rem;
    }

    .phone-frame {
        position: relative;
        width: 100%;
        max-width: 274px;
        padding: 10px;
        border-radius: 2rem;
        background: linear-gradient(145deg, #1e293b, #0f172a);
        box-shadow: 0 22px 45px -12px rgba(15, 23, 42, 0.35), 0 0 0 1px rgba(255, 255, 255, 0.08) inset;
    }

    .phone-notch {
        width: 72px;
        height: 5px;
        margin: 0 auto 8px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.18);
    }

    .phone-screen {
        position: relative;
        width: 100%;
        aspect-ratio: 258 / 560;
        border-radius: 1.35rem;
        overflow: hidden;
        background: #ffffff;
        user-select: none;
        touch-action: pan-y;
    }

    .tutorial-page.is-editing .phone-screen {
        cursor: crosshair;
        touch-action: none;
        outline: 2px dashed rgba(76, 159, 138, 0.55);
        outline-offset: 2px;
    }

    .phone-screen img {
        display: block;
        width: 100%;
        height: 100%;
        object-fit: cover;
        pointer-events: none;
    }

    .phone-svg-layer {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        z-index: 2;
        pointer-events: none;
        overflow: visible;
    }

    .phone-labels-layer {
        position: absolute;
        inset: 0;
        z-index: 3;
        pointer-events: none;
    }

    .arrow-label-pill {
        position: absolute;
        transform: translate(-50%, -50%);
        padding: 0.22rem 0.52rem;
        border-radius: 999px;
        color: #ffffff;
        font-size: 0.68rem;
        font-weight: 800;
        line-height: 1.2;
        white-space: nowrap;
        border: 1.5px solid rgba(255, 255, 255, 0.95);
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.28);
        letter-spacing: 0.01em;
    }

    .tutorial-page.is-editing .arrow-label-pill {
        pointer-events: auto;
        cursor: pointer;
    }

    .phone-handles-layer {
        display: none;
        position: absolute;
        inset: 0;
        z-index: 4;
    }

    .tutorial-page.is-editing .phone-handles-layer {
        display: block;
    }

    .arrow-handle {
        position: absolute;
        width: 16px;
        height: 16px;
        border-radius: 999px;
        transform: translate(-50%, -50%);
        cursor: grab;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.45);
        transition: transform 0.12s ease;
    }

    .arrow-handle:active {
        cursor: grabbing;
        transform: translate(-50%, -50%) scale(1.2);
    }

    .arrow-handle.is-tail {
        background: #ffffff;
        border: 3px solid var(--handle-color, #4C9F8A);
    }

    .arrow-handle.is-tip {
        background: var(--handle-color, #ef4444);
        border: 2.5px solid #ffffff;
    }

    .arrow-handle.is-selected {
        box-shadow: 0 0 0 4px rgba(255, 255, 255, 0.9), 0 0 0 6px var(--handle-color, #4C9F8A);
    }

    @keyframes pulseRing {
        0% {
            transform: scale(0.8);
            opacity: 0.95;
        }
        75% {
            transform: scale(1.85);
            opacity: 0;
        }
        100% {
            transform: scale(1.85);
            opacity: 0;
        }
    }

    .arrow-pulse-circle {
        transform-box: fill-box;
        transform-origin: center;
        animation: pulseRing 2.1s cubic-bezier(0.24, 0, 0.38, 1) infinite;
    }

    .phone-caption {
        font-size: 0.78rem;
        color: var(--tut-muted);
        text-align: center;
        font-weight: 600;
    }

    /* Bottom Summary & Next Steps */
    .tut-summary-box {
        margin-top: 2.75rem;
        background: var(--tut-surface);
        border: 1px solid var(--tut-border);
        border-radius: 1.5rem;
        padding: 2rem;
        box-shadow: var(--shadow-md);
    }

    .tut-summary-box h2 {
        margin: 0 0 0.4rem;
        font-size: 1.35rem;
        font-weight: 800;
        color: var(--tut-primary);
    }

    .tut-summary-sub {
        margin: 0 0 1.4rem;
        color: var(--tut-muted);
        font-size: 0.95rem;
    }

    .tut-next-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 1rem;
        margin-bottom: 1.5rem;
    }

    .tut-next-item {
        padding: 1.1rem;
        border-radius: 1rem;
        background: var(--tut-bg);
        border: 1px solid var(--tut-border);
    }

    .tut-next-item i {
        color: var(--tut-secondary);
        font-size: 1.15rem;
        margin-bottom: 0.55rem;
    }

    .tut-next-item h3 {
        margin: 0 0 0.35rem;
        font-size: 0.98rem;
        font-weight: 800;
        color: var(--tut-text);
    }

    .tut-next-item p {
        margin: 0;
        font-size: 0.87rem;
        line-height: 1.55;
        color: var(--tut-muted);
    }

    .tut-bottom-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 0.75rem;
    }

    .tut-btn-primary {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.75rem 1.35rem;
        border-radius: 0.85rem;
        background: linear-gradient(135deg, #2C3E50 0%, #4C9F8A 100%);
        color: #ffffff;
        font-size: 0.92rem;
        font-weight: 700;
        text-decoration: none;
        transition: transform 0.2s ease, opacity 0.2s ease;
    }

    .tut-btn-primary:hover {
        transform: translateY(-1px);
        opacity: 0.95;
    }

    .tut-btn-secondary {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.75rem 1.25rem;
        border-radius: 0.85rem;
        background: var(--tut-bg);
        border: 1px solid var(--tut-border);
        color: var(--tut-text);
        font-size: 0.92rem;
        font-weight: 700;
        text-decoration: none;
        transition: border-color 0.2s ease;
    }

    .tut-btn-secondary:hover {
        border-color: var(--tut-secondary);
        color: var(--tut-secondary);
    }

    @media (max-width: 860px) {
        .tut-step-card {
            grid-template-columns: 1fr;
            padding: 1.35rem;
            gap: 1.5rem;
        }

        .tut-step-card.is-reversed .tut-step-content,
        .tut-step-card.is-reversed .tut-step-visual {
            order: initial;
        }

        .tut-hero {
            padding: 1.5rem 1.25rem;
        }

        .arrow-studio {
            position: static;
        }
    }
</style>
@endpush

@section('content')
<div class="tutorial-page" id="tutorialPage">
    <!-- Breadcrumb & Arrow Editor Toggle -->
    <div class="tut-topbar">
        <nav class="tut-breadcrumb" aria-label="Breadcrumb">
            <a href="{{ route('home') }}">Home</a>
            <span>/</span>
            <a href="{{ route('tutorials.index') }}">How to Use</a>
            <span>/</span>
            <span class="current">Send a Borrow Request</span>
        </nav>

        <button type="button" class="tut-edit-toggle" id="toggleArrowEditor" aria-pressed="false">
            <i class="fas fa-location-arrow"></i>
            <span id="toggleArrowEditorLabel">Edit Arrows</span>
        </button>
    </div>

    <!-- Hero -->
    <header class="tut-hero">
        <span class="tut-hero-badge">
            <i class="fas fa-book-open-reader"></i> How to Use • 5-Step Guide
        </span>
        <h1>How to Send a Borrow Request</h1>
        <p class="tut-hero-lead">
            Follow these 5 simple steps to find an available book on OpenShelf, send a borrow request to its owner, and coordinate pickup over WhatsApp.
        </p>

        <div class="tut-journey" aria-label="Tutorial step navigation">
            @foreach ($steps as $index => $step)
                <a href="#{{ $step['id'] }}" class="tut-journey-pill">
                    <span class="tut-journey-num">{{ $step['number'] }}</span>
                    <span>{{ $step['shortTitle'] }}</span>
                </a>
                @if (!$loop->last)
                    <i class="fas fa-arrow-right tut-journey-arrow" aria-hidden="true"></i>
                @endif
            @endforeach
        </div>
    </header>

    <!-- Interactive Arrow Studio (Visible in Edit Mode) -->
    <section class="arrow-studio" id="arrowStudio" aria-label="Arrow Sign Editor">
        <div class="arrow-studio-head">
            <div>
                <div class="arrow-studio-title">
                    <i class="fas fa-wand-magic-sparkles"></i>
                    <span>Arrow Sign Studio</span>
                    <span class="studio-toast" id="studioStatus" hidden></span>
                </div>
                <p class="arrow-studio-hint">
                    Click or drag on any phone screenshot to add an arrow sign, or drag the white (tail) and colored (tip) circles to move existing arrows.
                </p>
            </div>
            <div class="arrow-studio-actions">
                <button type="button" class="studio-btn studio-btn-primary" id="studioAddBtn">
                    <i class="fas fa-plus"></i> Add Arrow
                </button>
                <button type="button" class="studio-btn" id="studioCopyJsonBtn">
                    <i class="fas fa-copy"></i> Copy JSON
                </button>
                <button type="button" class="studio-btn" id="studioCopyPhpBtn">
                    <i class="fas fa-code"></i> Copy PHP
                </button>
                <button type="button" class="studio-btn" id="studioResetBtn">
                    <i class="fas fa-rotate-left"></i> Reset
                </button>
                <button type="button" class="studio-btn" id="studioDoneBtn">
                    <i class="fas fa-check"></i> Done
                </button>
            </div>
        </div>

        <div class="arrow-studio-controls">
            <div class="studio-field">
                <label for="studioStepSelect">Step</label>
                <select id="studioStepSelect" class="studio-select">
                    @foreach ($steps as $idx => $step)
                        <option value="{{ $idx }}">Step {{ $step['number'] }}: {{ $step['shortTitle'] }}</option>
                    @endforeach
                </select>
            </div>

            <div class="studio-field">
                <label for="studioArrowSelect">Arrow Sign</label>
                <select id="studioArrowSelect" class="studio-select"></select>
            </div>

            <div class="studio-field">
                <label for="studioLabelInput">Arrow Label (optional)</label>
                <input type="text" id="studioLabelInput" class="studio-input" maxlength="40" placeholder="e.g. Click here">
            </div>

            <div class="studio-field">
                <label for="studioCurveInput">Curve (<span id="studioCurveVal">0</span>)</label>
                <input type="range" id="studioCurveInput" min="-40" max="40" step="1" value="0">
            </div>

            <div class="studio-field">
                <label>Color</label>
                <div class="studio-colors" id="studioColorSwatches">
                    <button type="button" class="studio-swatch" data-color="#4C9F8A" style="background:#4C9F8A" title="OpenShelf Teal"></button>
                    <button type="button" class="studio-swatch" data-color="#ef4444" style="background:#ef4444" title="Coral Red"></button>
                    <button type="button" class="studio-swatch" data-color="#3b82f6" style="background:#3b82f6" title="Blue"></button>
                    <button type="button" class="studio-swatch" data-color="#f59e0b" style="background:#f59e0b" title="Amber"></button>
                    <button type="button" class="studio-swatch" data-color="#10b981" style="background:#10b981" title="Emerald"></button>
                    <button type="button" class="studio-swatch" data-color="#7c3aed" style="background:#7c3aed" title="Purple"></button>
                    <input type="color" id="studioColorPicker" value="#4C9F8A" title="Custom color" style="width:26px;height:24px;padding:0;border:none;background:transparent;cursor:pointer;">
                </div>
            </div>

            <div class="studio-field">
                <label>Options</label>
                <div style="display:flex;align-items:center;justify-content:space-between;gap:0.5rem;">
                    <label style="display:inline-flex;align-items:center;gap:0.35rem;text-transform:none;font-size:0.82rem;color:var(--tut-text);cursor:pointer;">
                        <input type="checkbox" id="studioPulseInput"> Pulse ring
                    </label>
                    <button type="button" class="studio-btn studio-btn-danger" id="studioDeleteBtn">
                        <i class="fas fa-trash-alt"></i> Delete
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- Steps List -->
    <div class="tut-steps-list">
        @foreach ($steps as $idx => $step)
            <article class="tut-step-card {{ $idx % 2 === 1 ? 'is-reversed' : '' }}" id="{{ $step['id'] }}" data-step-index="{{ $idx }}">
                <div class="tut-step-content">
                    <div class="tut-step-header">
                        <span class="tut-step-num">Step 0{{ $step['number'] }}</span>
                        <span class="tut-step-route">{{ $step['pageBadge'] }}</span>
                    </div>

                    <h2>{{ $step['title'] }}</h2>
                    <p class="tut-step-summary">{{ $step['summary'] }}</p>

                    <ul class="tut-checklist">
                        @foreach ($step['checklist'] as $item)
                            <li>
                                <i class="fas fa-check-circle" aria-hidden="true"></i>
                                <span>{{ $item }}</span>
                            </li>
                        @endforeach
                    </ul>

                    <div class="tut-step-footer">
                        @if (!empty($step['ctaUrl']) && !empty($step['ctaLabel']))
                            <a href="{{ $step['ctaUrl'] }}" class="tut-cta-link">
                                {{ $step['ctaLabel'] }} <i class="fas fa-arrow-right"></i>
                            </a>
                        @endif

                        <button type="button" class="studio-btn studio-btn-primary tut-step-add-arrow" data-add-step="{{ $idx }}">
                            <i class="fas fa-plus"></i> Add Arrow to Step {{ $step['number'] }}
                        </button>
                    </div>

                    <div class="tut-arrow-legend" data-legend-step="{{ $idx }}"></div>
                </div>

                <div class="tut-step-visual">
                    <div class="phone-frame">
                        <div class="phone-notch" aria-hidden="true"></div>
                        <div class="phone-screen" data-screen-step="{{ $idx }}">
                            <img src="{{ asset($step['screenshot']) }}" alt="{{ $step['screenshotAlt'] }}" draggable="false">
                            <svg class="phone-svg-layer" viewBox="0 0 258 560" preserveAspectRatio="none" data-svg-step="{{ $idx }}"></svg>
                            <div class="phone-labels-layer" data-labels-step="{{ $idx }}"></div>
                            <div class="phone-handles-layer" data-handles-step="{{ $idx }}"></div>
                        </div>
                    </div>
                    <div class="phone-caption">Screenshot: {{ basename($step['screenshot']) }}</div>
                </div>
            </article>
        @endforeach
    </div>

    <!-- Bottom Summary -->
    <section class="tut-summary-box">
        <h2>What Happens Next?</h2>
        <p class="tut-summary-sub">Once your borrow request is sent, here is how the rest of the handoff works:</p>

        <div class="tut-next-grid">
            <div class="tut-next-item">
                <i class="fas fa-bell"></i>
                <h3>1. Owner Gets Notified</h3>
                <p>Your request appears in the owner's Incoming Requests tab with your selected duration and optional message.</p>
            </div>
            <div class="tut-next-item">
                <i class="fab fa-whatsapp"></i>
                <h3>2. Contact &amp; Pick Up</h3>
                <p>Use the <strong>Contact</strong> button in your <strong>Sent</strong> tab to message the owner on WhatsApp and meet on campus to collect the book.</p>
            </div>
            <div class="tut-next-item">
                <i class="fas fa-handshake"></i>
                <h3>3. Read &amp; Return on Time</h3>
                <p>Track your due date from <strong>My Borrowed</strong> and return the book in great condition when you are done.</p>
            </div>
        </div>

        <div class="tut-bottom-actions">
            <a href="{{ route('books') }}" class="tut-btn-primary">
                <i class="fas fa-book"></i> Browse Books Now
            </a>
            <a href="{{ route('requests.index') }}" class="tut-btn-secondary">
                <i class="fas fa-paper-plane"></i> Go to Requests
            </a>
            <a href="{{ route('tutorials.index') }}" class="tut-btn-secondary">
                <i class="fas fa-compass"></i> All How-to-Use Guides
            </a>
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script>
(function () {
    const STORAGE_KEY = 'openshelf_tutorial_arrows_sent_borrow_request_v1';
    const SCREEN_W = 258;
    const SCREEN_H = 560;
    const DEFAULT_STEP_ARROWS = @json(array_map(fn($s) => $s['arrows'], $steps));

    const pageEl = document.getElementById('tutorialPage');
    const toggleBtn = document.getElementById('toggleArrowEditor');
    const toggleLabel = document.getElementById('toggleArrowEditorLabel');
    const studioStatus = document.getElementById('studioStatus');

    const stepSelect = document.getElementById('studioStepSelect');
    const arrowSelect = document.getElementById('studioArrowSelect');
    const labelInput = document.getElementById('studioLabelInput');
    const curveInput = document.getElementById('studioCurveInput');
    const curveVal = document.getElementById('studioCurveVal');
    const colorSwatches = document.getElementById('studioColorSwatches');
    const colorPicker = document.getElementById('studioColorPicker');
    const pulseInput = document.getElementById('studioPulseInput');

    const addBtn = document.getElementById('studioAddBtn');
    const deleteBtn = document.getElementById('studioDeleteBtn');
    const copyJsonBtn = document.getElementById('studioCopyJsonBtn');
    const copyPhpBtn = document.getElementById('studioCopyPhpBtn');
    const resetBtn = document.getElementById('studioResetBtn');
    const doneBtn = document.getElementById('studioDoneBtn');

    let isEditing = false;
    let selectedStep = 0;
    let selectedArrowIdx = 0;
    let statusTimer = null;

    function cloneDefaults() {
        return JSON.parse(JSON.stringify(DEFAULT_STEP_ARROWS));
    }

    function loadArrows() {
        try {
            const raw = localStorage.getItem(STORAGE_KEY);
            if (!raw) return cloneDefaults();
            const parsed = JSON.parse(raw);
            if (Array.isArray(parsed) && parsed.length === DEFAULT_STEP_ARROWS.length) {
                return parsed;
            }
        } catch (err) {
            console.warn('Could not read saved tutorial arrows:', err);
        }
        return cloneDefaults();
    }

    let stepArrows = loadArrows();

    function saveArrows() {
        try {
            localStorage.setItem(STORAGE_KEY, JSON.stringify(stepArrows));
        } catch (err) {
            console.warn('Could not save tutorial arrows:', err);
        }
    }

    function showStatus(msg) {
        if (!studioStatus) return;
        studioStatus.textContent = msg;
        studioStatus.hidden = false;
        clearTimeout(statusTimer);
        statusTimer = setTimeout(() => {
            studioStatus.hidden = true;
        }, 2400);
    }

    function clamp(val, min, max) {
        return Math.max(min, Math.min(max, val));
    }

    function round1(val) {
        return Math.round(val * 10) / 10;
    }

    function computeCurvePath(arrow) {
        const x1 = (arrow.fromX / 100) * SCREEN_W;
        const y1 = (arrow.fromY / 100) * SCREEN_H;
        const x2 = (arrow.toX / 100) * SCREEN_W;
        const y2 = (arrow.toY / 100) * SCREEN_H;

        const dx = x2 - x1;
        const dy = y2 - y1;
        const len = Math.hypot(dx, dy) || 1;
        const nx = -dy / len;
        const ny = dx / len;
        const curve = Number(arrow.curve || 0) * 1.4;

        const cx = (x1 + x2) / 2 + nx * curve;
        const cy = (y1 + y2) / 2 + ny * curve;

        return {
            x1,
            y1,
            x2,
            y2,
            d: `M ${x1.toFixed(1)} ${y1.toFixed(1)} Q ${cx.toFixed(1)} ${cy.toFixed(1)} ${x2.toFixed(1)} ${y2.toFixed(1)}`
        };
    }

    function renderStep(stepIdx) {
        const svg = document.querySelector(`[data-svg-step="${stepIdx}"]`);
        const labelsLayer = document.querySelector(`[data-labels-step="${stepIdx}"]`);
        const handlesLayer = document.querySelector(`[data-handles-step="${stepIdx}"]`);
        const legendLayer = document.querySelector(`[data-legend-step="${stepIdx}"]`);
        if (!svg || !labelsLayer || !handlesLayer || !legendLayer) return;

        const arrows = stepArrows[stepIdx] || [];
        const svgNS = 'http://www.w3.org/2000/svg';

        svg.replaceChildren();
        labelsLayer.replaceChildren();
        handlesLayer.replaceChildren();
        legendLayer.replaceChildren();

        const defs = document.createElementNS(svgNS, 'defs');
        svg.appendChild(defs);

        arrows.forEach((arrow, arrowIdx) => {
            const color = arrow.color || '#4C9F8A';
            const markerId = `arrow-head-${stepIdx}-${arrowIdx}`;
            const geom = computeCurvePath(arrow);
            const isSelected = isEditing && selectedStep === stepIdx && selectedArrowIdx === arrowIdx;

            // Arrowhead marker
            const marker = document.createElementNS(svgNS, 'marker');
            marker.setAttribute('id', markerId);
            marker.setAttribute('viewBox', '0 0 10 10');
            marker.setAttribute('refX', '8');
            marker.setAttribute('refY', '5');
            marker.setAttribute('markerWidth', '5.5');
            marker.setAttribute('markerHeight', '5.5');
            marker.setAttribute('orient', 'auto-start-reverse');

            const tip = document.createElementNS(svgNS, 'path');
            tip.setAttribute('d', 'M 0 1 L 10 5 L 0 9 z');
            tip.setAttribute('fill', color);
            marker.appendChild(tip);
            defs.appendChild(marker);

            // Pulse ring at tip
            if (arrow.pulse) {
                const ring = document.createElementNS(svgNS, 'circle');
                ring.setAttribute('cx', geom.x2.toFixed(1));
                ring.setAttribute('cy', geom.y2.toFixed(1));
                ring.setAttribute('r', '9');
                ring.setAttribute('fill', 'none');
                ring.setAttribute('stroke', color);
                ring.setAttribute('stroke-width', '2.5');
                ring.classList.add('arrow-pulse-circle');
                svg.appendChild(ring);

                const dot = document.createElementNS(svgNS, 'circle');
                dot.setAttribute('cx', geom.x2.toFixed(1));
                dot.setAttribute('cy', geom.y2.toFixed(1));
                dot.setAttribute('r', '3.5');
                dot.setAttribute('fill', color);
                dot.setAttribute('opacity', '0.35');
                svg.appendChild(dot);
            }

            // Crisp white halo under arrow for readability on any background
            const halo = document.createElementNS(svgNS, 'path');
            halo.setAttribute('d', geom.d);
            halo.setAttribute('fill', 'none');
            halo.setAttribute('stroke', isSelected ? '#ffffff' : 'rgba(255,255,255,0.9)');
            halo.setAttribute('stroke-width', isSelected ? '7.5' : '6');
            halo.setAttribute('stroke-linecap', 'round');
            svg.appendChild(halo);

            // Main colored arrow path
            const path = document.createElementNS(svgNS, 'path');
            path.setAttribute('d', geom.d);
            path.setAttribute('fill', 'none');
            path.setAttribute('stroke', color);
            path.setAttribute('stroke-width', '3.2');
            path.setAttribute('stroke-linecap', 'round');
            path.setAttribute('marker-end', `url(#${markerId})`);
            svg.appendChild(path);

            // Optional floating label pill at tail
            const labelText = (arrow.label || '').trim();
            if (labelText !== '') {
                const pill = document.createElement('span');
                pill.className = 'arrow-label-pill';
                pill.style.left = `${clamp(arrow.fromX, 16, 84)}%`;
                pill.style.top = `${clamp(arrow.fromY, 5, 95)}%`;
                pill.style.background = color;
                pill.textContent = labelText;
                if (isEditing) {
                    pill.addEventListener('click', (e) => {
                        e.stopPropagation();
                        selectArrow(stepIdx, arrowIdx);
                    });
                }
                labelsLayer.appendChild(pill);
            }

            // Interactive drag handles (tail + tip) for Edit Mode
            const tailHandle = document.createElement('div');
            tailHandle.className = 'arrow-handle is-tail' + (isSelected ? ' is-selected' : '');
            tailHandle.style.left = `${arrow.fromX}%`;
            tailHandle.style.top = `${arrow.fromY}%`;
            tailHandle.style.setProperty('--handle-color', color);
            tailHandle.title = 'Drag arrow tail';
            attachDragHandle(tailHandle, stepIdx, arrowIdx, 'tail');
            handlesLayer.appendChild(tailHandle);

            const tipHandle = document.createElement('div');
            tipHandle.className = 'arrow-handle is-tip' + (isSelected ? ' is-selected' : '');
            tipHandle.style.left = `${arrow.toX}%`;
            tipHandle.style.top = `${arrow.toY}%`;
            tipHandle.style.setProperty('--handle-color', color);
            tipHandle.title = 'Drag arrow tip';
            attachDragHandle(tipHandle, stepIdx, arrowIdx, 'tip');
            handlesLayer.appendChild(tipHandle);

            // Legend chip under step checklist
            const chip = document.createElement('span');
            chip.className = 'tut-legend-chip' + (isSelected ? ' is-selected' : '');
            const dot = document.createElement('span');
            dot.className = 'tut-legend-dot';
            dot.style.background = color;
            const chipText = document.createElement('span');
            chipText.textContent = labelText || `Arrow #${arrowIdx + 1}`;
            chip.appendChild(dot);
            chip.appendChild(chipText);
            chip.addEventListener('click', () => {
                if (!isEditing) return;
                selectArrow(stepIdx, arrowIdx);
            });
            legendLayer.appendChild(chip);
        });
    }

    function renderAll() {
        for (let i = 0; i < stepArrows.length; i++) {
            renderStep(i);
        }
        syncStudioControls();
    }

    function selectArrow(stepIdx, arrowIdx) {
        selectedStep = stepIdx;
        const list = stepArrows[selectedStep] || [];
        selectedArrowIdx = list.length ? clamp(arrowIdx, 0, list.length - 1) : -1;
        renderAll();
    }

    function syncStudioControls() {
        if (!stepSelect || !arrowSelect) return;
        stepSelect.value = String(selectedStep);

        const list = stepArrows[selectedStep] || [];
        arrowSelect.replaceChildren();

        if (!list.length) {
            const opt = document.createElement('option');
            opt.value = '-1';
            opt.textContent = 'No arrows on this step';
            arrowSelect.appendChild(opt);
            selectedArrowIdx = -1;
            labelInput.value = '';
            labelInput.disabled = true;
            curveInput.disabled = true;
            pulseInput.disabled = true;
            deleteBtn.disabled = true;
            return;
        }

        if (selectedArrowIdx < 0 || selectedArrowIdx >= list.length) {
            selectedArrowIdx = 0;
        }

        list.forEach((a, idx) => {
            const opt = document.createElement('option');
            opt.value = String(idx);
            const name = (a.label || '').trim() || `Arrow #${idx + 1}`;
            opt.textContent = `#${idx + 1}: ${name}`;
            arrowSelect.appendChild(opt);
        });

        arrowSelect.value = String(selectedArrowIdx);
        const active = list[selectedArrowIdx];

        labelInput.disabled = false;
        curveInput.disabled = false;
        pulseInput.disabled = false;
        deleteBtn.disabled = false;

        labelInput.value = active.label || '';
        curveInput.value = String(active.curve ?? 0);
        curveVal.textContent = String(active.curve ?? 0);
        pulseInput.checked = Boolean(active.pulse);
        colorPicker.value = active.color || '#4C9F8A';

        colorSwatches.querySelectorAll('.studio-swatch').forEach((btn) => {
            btn.classList.toggle('is-selected', btn.dataset.color.toLowerCase() === (active.color || '').toLowerCase());
        });
    }

    function getActiveArrow() {
        const list = stepArrows[selectedStep];
        if (!list || selectedArrowIdx < 0 || selectedArrowIdx >= list.length) return null;
        return list[selectedArrowIdx];
    }

    function screenPointFromEvent(screenEl, clientX, clientY) {
        const rect = screenEl.getBoundingClientRect();
        const x = clamp(((clientX - rect.left) / rect.width) * 100, 2, 98);
        const y = clamp(((clientY - rect.top) / rect.height) * 100, 2, 98);
        return { x: round1(x), y: round1(y) };
    }

    function attachDragHandle(handleEl, stepIdx, arrowIdx, endType) {
        handleEl.addEventListener('pointerdown', (e) => {
            if (!isEditing) return;
            e.preventDefault();
            e.stopPropagation();
            selectArrow(stepIdx, arrowIdx);

            const screenEl = document.querySelector(`[data-screen-step="${stepIdx}"]`);
            if (!screenEl) return;

            handleEl.setPointerCapture(e.pointerId);

            function onMove(ev) {
                const pt = screenPointFromEvent(screenEl, ev.clientX, ev.clientY);
                const arrow = stepArrows[stepIdx][arrowIdx];
                if (!arrow) return;
                if (endType === 'tail') {
                    arrow.fromX = pt.x;
                    arrow.fromY = pt.y;
                } else {
                    arrow.toX = pt.x;
                    arrow.toY = pt.y;
                }
                renderStep(stepIdx);
            }

            function onUp() {
                handleEl.removeEventListener('pointermove', onMove);
                handleEl.removeEventListener('pointerup', onUp);
                handleEl.removeEventListener('pointercancel', onUp);
                saveArrows();
                showStatus('Saved locally');
            }

            handleEl.addEventListener('pointermove', onMove);
            handleEl.addEventListener('pointerup', onUp);
            handleEl.addEventListener('pointercancel', onUp);
        });
    }

    function addArrowToStep(stepIdx, customCoords) {
        const list = stepArrows[stepIdx];
        if (!list) return;
        const newArrow = {
            id: `s${stepIdx + 1}-a${Date.now().toString(36)}`,
            fromX: customCoords ? customCoords.fromX : 24,
            fromY: customCoords ? customCoords.fromY : 32,
            toX: customCoords ? customCoords.toX : 54,
            toY: customCoords ? customCoords.toY : 42,
            curve: -10,
            color: '#ef4444',
            label: 'New arrow',
            pulse: true
        };
        list.push(newArrow);
        selectedStep = stepIdx;
        selectedArrowIdx = list.length - 1;
        saveArrows();
        renderAll();
        showStatus('Arrow added');
    }

    // Click-and-drag directly on a phone screen in edit mode to draw a new arrow
    document.querySelectorAll('[data-screen-step]').forEach((screenEl) => {
        screenEl.addEventListener('pointerdown', (e) => {
            if (!isEditing) return;
            if (e.target.closest('.arrow-handle') || e.target.closest('.arrow-label-pill')) return;
            e.preventDefault();

            const stepIdx = Number(screenEl.dataset.screenStep);
            const start = screenPointFromEvent(screenEl, e.clientX, e.clientY);
            let moved = false;

            function onMove(ev) {
                const cur = screenPointFromEvent(screenEl, ev.clientX, ev.clientY);
                if (Math.hypot(cur.x - start.x, cur.y - start.y) > 3) {
                    moved = true;
                }
            }

            function onUp(ev) {
                window.removeEventListener('pointermove', onMove);
                window.removeEventListener('pointerup', onUp);
                const end = screenPointFromEvent(screenEl, ev.clientX, ev.clientY);
                if (moved) {
                    addArrowToStep(stepIdx, {
                        fromX: start.x,
                        fromY: start.y,
                        toX: end.x,
                        toY: end.y
                    });
                } else {
                    addArrowToStep(stepIdx, {
                        fromX: clamp(round1(end.x - 22), 10, 88),
                        fromY: clamp(round1(end.y - 10), 6, 92),
                        toX: end.x,
                        toY: end.y
                    });
                }
            }

            window.addEventListener('pointermove', onMove);
            window.addEventListener('pointerup', onUp);
        });
    });

    function setEditMode(active) {
        isEditing = active;
        pageEl.classList.toggle('is-editing', active);
        toggleBtn.classList.toggle('is-active', active);
        toggleBtn.setAttribute('aria-pressed', String(active));
        toggleLabel.textContent = active ? 'Close Editor' : 'Edit Arrows';
        renderAll();
    }

    toggleBtn.addEventListener('click', () => setEditMode(!isEditing));
    doneBtn.addEventListener('click', () => setEditMode(false));

    stepSelect.addEventListener('change', () => {
        selectArrow(Number(stepSelect.value), 0);
    });

    arrowSelect.addEventListener('change', () => {
        selectArrow(selectedStep, Number(arrowSelect.value));
    });

    labelInput.addEventListener('input', () => {
        const active = getActiveArrow();
        if (!active) return;
        active.label = labelInput.value;
        saveArrows();
        renderStep(selectedStep);
        const opt = arrowSelect.options[selectedArrowIdx];
        if (opt) {
            opt.textContent = `#${selectedArrowIdx + 1}: ${active.label.trim() || `Arrow #${selectedArrowIdx + 1}`}`;
        }
    });

    curveInput.addEventListener('input', () => {
        const active = getActiveArrow();
        if (!active) return;
        active.curve = Number(curveInput.value);
        curveVal.textContent = curveInput.value;
        saveArrows();
        renderStep(selectedStep);
    });

    pulseInput.addEventListener('change', () => {
        const active = getActiveArrow();
        if (!active) return;
        active.pulse = pulseInput.checked;
        saveArrows();
        renderStep(selectedStep);
    });

    colorSwatches.querySelectorAll('.studio-swatch').forEach((btn) => {
        btn.addEventListener('click', () => {
            const active = getActiveArrow();
            if (!active) return;
            active.color = btn.dataset.color;
            saveArrows();
            renderAll();
        });
    });

    colorPicker.addEventListener('input', () => {
        const active = getActiveArrow();
        if (!active) return;
        active.color = colorPicker.value;
        saveArrows();
        renderAll();
    });

    addBtn.addEventListener('click', () => addArrowToStep(selectedStep));

    document.querySelectorAll('[data-add-step]').forEach((btn) => {
        btn.addEventListener('click', () => {
            addArrowToStep(Number(btn.dataset.addStep));
        });
    });

    deleteBtn.addEventListener('click', () => {
        const list = stepArrows[selectedStep];
        if (!list || selectedArrowIdx < 0 || selectedArrowIdx >= list.length) return;
        list.splice(selectedArrowIdx, 1);
        selectedArrowIdx = list.length ? Math.min(selectedArrowIdx, list.length - 1) : -1;
        saveArrows();
        renderAll();
        showStatus('Arrow removed');
    });

    resetBtn.addEventListener('click', () => {
        localStorage.removeItem(STORAGE_KEY);
        stepArrows = cloneDefaults();
        selectedArrowIdx = 0;
        renderAll();
        showStatus('Reset to default arrows');
    });

    function toPhpLiteral(val, indent = 0) {
        const pad = '    '.repeat(indent);
        if (Array.isArray(val)) {
            if (!val.length) return '[]';
            const items = val.map((item) => '    '.repeat(indent + 1) + toPhpLiteral(item, indent + 1));
            return '[\n' + items.join(',\n') + '\n' + pad + ']';
        }
        if (val && typeof val === 'object') {
            const entries = Object.entries(val).map(([k, v]) => {
                return '    '.repeat(indent + 1) + `'${k}' => ${toPhpLiteral(v, indent + 1)}`;
            });
            return '[\n' + entries.join(',\n') + '\n' + pad + ']';
        }
        if (typeof val === 'string') {
            return `'${val.replace(/\\/g, '\\\\').replace(/'/g, "\\'")}'`;
        }
        if (typeof val === 'boolean') return val ? 'true' : 'false';
        return String(val);
    }

    async function copyText(text, successMsg) {
        try {
            await navigator.clipboard.writeText(text);
            showStatus(successMsg);
        } catch (err) {
            console.warn('Clipboard copy failed:', err);
            showStatus('Copy blocked by browser');
        }
    }

    copyJsonBtn.addEventListener('click', () => {
        copyText(JSON.stringify(stepArrows, null, 2), 'Copied JSON config!');
    });

    copyPhpBtn.addEventListener('click', () => {
        copyText(toPhpLiteral(stepArrows, 0), 'Copied PHP array!');
    });

    // Support opening directly in edit mode via ?edit=1 or ?edit=arrows
    const params = new URLSearchParams(window.location.search);
    if (params.get('edit') === '1' || params.get('edit') === 'arrows') {
        setEditMode(true);
    } else {
        renderAll();
    }
})();
</script>
@endpush
