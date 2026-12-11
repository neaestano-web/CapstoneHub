@extends(auth()->check() ? (auth()->user()->role === 'admin' ? 'layouts.admin' : 'layouts.app') : 'layouts.public')
@section('title', 'Similarity Checker — JHCSC Capstone Portal')

@section('content')
<style>
    /* Theme Engine Integration (Clean Light, Warm Sepia, Custom Canvas & Accent) */
    .sim-theme-surface {
        background-color: var(--guest-bg-surface, #ffffff) !important;
        border-color: var(--guest-border, #e2e8f0) !important;
        color: var(--guest-text-main, #334155) !important;
        box-shadow: var(--guest-card-shadow, 0 2px 10px rgba(15, 23, 42, 0.04));
        transition: background-color 0.2s ease, border-color 0.2s ease, color 0.2s ease;
    }

    .sim-theme-subtle {
        background-color: var(--guest-bg-input, #f8fafc) !important;
        border-color: var(--guest-border, #e2e8f0) !important;
        color: var(--guest-text-main, #334155) !important;
    }

    .sim-theme-heading {
        color: var(--guest-text-headings, #0f172a) !important;
    }

    .sim-theme-text {
        color: var(--guest-text-main, #334155) !important;
    }

    .sim-theme-muted {
        color: var(--guest-text-muted, #64748b) !important;
    }

    .sim-theme-border {
        border-color: var(--guest-border, #e2e8f0) !important;
    }

    .sim-theme-input {
        background-color: var(--guest-bg-input, #f8fafc) !important;
        border-color: var(--guest-border, #e2e8f0) !important;
        color: var(--guest-text-headings, #0f172a) !important;
    }

    .sim-theme-input::placeholder {
        color: var(--guest-text-muted, #64748b) !important;
        opacity: 0.78;
    }

    .sim-theme-input:focus {
        border-color: var(--guest-accent, #0c4233) !important;
        box-shadow: 0 0 0 3px var(--guest-accent-glow, rgba(12, 66, 51, 0.18)) !important;
    }

    .sim-theme-primary-btn {
        background: var(--guest-accent, #0c4233) !important;
        color: var(--guest-accent-text, #ffffff) !important;
        border: 1px solid var(--guest-accent, #0c4233) !important;
        box-shadow: 0 4px 14px var(--guest-accent-glow, rgba(12, 66, 51, 0.25)) !important;
    }

    .sim-theme-primary-btn:hover {
        filter: brightness(1.08);
    }

    .sim-theme-secondary-btn {
        background: var(--guest-bg-input, #f1f5f9) !important;
        color: var(--guest-text-headings, #0f172a) !important;
        border: 1px solid var(--guest-border, #e2e8f0) !important;
    }

    .sim-theme-secondary-btn:hover {
        border-color: var(--guest-accent, #0c4233) !important;
        color: var(--guest-accent, #0c4233) !important;
    }

    .sim-theme-accent {
        color: var(--guest-accent, #0c4233) !important;
    }

    .sim-theme-title-link {
        color: var(--guest-text-headings, #0f172a) !important;
        font-size: calc(0.95rem * var(--guest-font-multiplier, 1));
    }

    .sim-theme-title-link:hover {
        color: var(--guest-accent, #0c4233) !important;
    }

    .sim-theme-badge-pill {
        background-color: var(--guest-bg-input, #f1f5f9) !important;
        border-color: var(--guest-border, #e2e8f0) !important;
        color: var(--guest-text-headings, #0f172a) !important;
    }

    .sim-theme-diff-body strong {
        color: var(--guest-text-headings, #0f172a);
    }

    /* ONLY MOBILE VIEW MINIMAL OVERRIDES (<= 640px) */
    @media (max-width: 640px) {
        .sim-mobile-container {
            padding-left: 0.25rem !important;
            padding-right: 0.25rem !important;
            padding-bottom: 2.5rem !important;
            margin-top: -0.25rem !important;
        }

        .sim-mobile-header {
            padding-bottom: 0.65rem !important;
        }

        .sim-mobile-title {
            font-size: 1.35rem !important;
            line-height: 1.25 !important;
            letter-spacing: -0.02em !important;
        }

        .sim-mobile-subtitle {
            font-size: 0.76rem !important;
            line-height: 1.4 !important;
            color: var(--guest-text-muted, #64748b) !important;
            margin-top: 0.25rem !important;
        }

        .sim-mobile-card {
            padding: 1rem !important;
            border-radius: 16px !important;
        }

        .sim-mobile-textarea {
            padding: 0.75rem !important;
            font-size: 0.84rem !important;
            min-height: 100px !important;
            line-height: 1.45 !important;
        }

        .sim-mobile-footnote {
            display: none !important;
        }

        .sim-mobile-btn {
            width: 100% !important;
            padding: 0.72rem 1rem !important;
        }

        .sim-mobile-result-card {
            padding: 0.95rem 1rem !important;
            border-radius: 16px !important;
        }
    }
</style>

<div class="sim-mobile-container space-y-6 max-w-5xl mx-auto pb-12 px-4 sm:px-6 lg:px-0 {{ !auth()->check() ? 'pt-4' : '' }}">
    {{-- HEADER SECTION --}}
    <div class="sim-mobile-header flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 pb-4 border-b sim-theme-border">
        <div>
            @if(auth()->check() && auth()->user()->role === 'admin')
                <div class="flex items-center gap-2">
                    <span class="text-xs font-bold uppercase tracking-wider sim-theme-muted">Administration</span>
                    <span class="sim-theme-muted opacity-50">/</span>
                    <span class="text-xs font-bold uppercase tracking-wider sim-theme-accent">Similarity Checker</span>
                </div>
            @endif
            <h1 class="sim-mobile-title text-2xl font-extrabold sim-theme-heading tracking-tight mt-1">Research Similarity Checker</h1>
            <p class="sim-mobile-subtitle sim-theme-muted text-xs font-medium mt-0.5">
                Screen proposed capstone titles, project context, general objectives, or specific objectives against published manuscripts to guarantee originality.
            </p>
        </div>
    </div>

    {{-- ERROR MESSAGES --}}
    @if (isset($errors) && $errors->any())
        <div class="p-4 bg-rose-500/10 border border-rose-500/30 text-rose-600 rounded-xl text-xs font-semibold space-y-1">
            @foreach ($errors->all() as $error)
                <p>✕ {{ $error }}</p>
            @endforeach
        </div>
    @endif

    {{-- INPUT CARD --}}
    <div class="sim-mobile-card sim-theme-surface rounded-2xl border p-5 sm:p-6 space-y-4">
        <form method="POST" action="{{ route('similarity-checker.check') }}" class="space-y-4">
            @csrf
            
            <div class="space-y-2">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-1 text-xs font-semibold">
                    <label for="query" class="sim-theme-heading">
                        Enter Research Title, Context, General Objective, or Specific Objectives
                    </label>
                    <div class="flex items-center gap-2 sim-theme-muted font-mono text-[11px] shrink-0">
                        <span id="queryCharCount">0 chars</span>
                        <span>·</span>
                        <span id="queryWordCount">0 words</span>
                        <button type="button" id="queryClearBtn" onclick="clearField('query')" class="sim-theme-muted hover:text-rose-500 font-bold ml-1 hidden" title="Clear">
                            ✕
                        </button>
                    </div>
                </div>

                <div class="relative">
                    <textarea
                        name="query"
                        id="query"
                        rows="4"
                        required
                        class="sim-mobile-textarea sim-theme-input w-full border rounded-xl p-3.5 text-xs font-medium outline-none transition leading-relaxed resize-y"
                        placeholder="Paste or enter your proposed research title, project context, general objective, or specific objectives here..."
                    >{{ old('query', $inputQuery ?? $inputTitle ?? $inputObjectives ?? '') }}</textarea>
                </div>
            </div>

            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pt-3 border-t sim-theme-border">
                <span class="sim-mobile-footnote text-xs sim-theme-muted font-medium">
                    Evaluates textual overlap and semantic intent against research titles, context, general objectives, and specific objectives.
                </span>

                <button type="submit" 
                        class="sim-mobile-btn sim-theme-primary-btn px-5 py-2.5 font-bold text-xs rounded-xl transition inline-flex items-center justify-center gap-2 shrink-0 cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <circle cx="11" cy="11" r="8"/>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"/>
                    </svg>
                    <span>Run Similarity Check</span>
                </button>
            </div>
        </form>
    </div>

    {{-- RESULTS SECTION --}}
    @if(isset($results) && $results->count() > 0)
        <div class="space-y-4 pt-2">
            <div class="flex items-center justify-between flex-wrap gap-2">
                <div>
                    <h2 class="text-sm font-bold sim-theme-heading">
                        Most Relevant Research {{ Str::plural('Project', $results->count()) }}
                    </h2>
                    <p class="text-[11px] sim-theme-muted">
                        Evaluated using combined textual keywords and Sentence Transformer semantic embeddings.
                    </p>
                </div>
                <span class="px-2.5 py-1 bg-amber-500/15 text-amber-600 border border-amber-500/30 text-xs font-bold rounded-lg">
                    {{ $results->count() }} {{ Str::plural('Match', $results->count()) }} Evaluated
                </span>
            </div>

            <div class="space-y-4">
                @foreach($results as $item)
                    <div class="sim-mobile-result-card sim-theme-surface rounded-2xl border p-4 sm:p-5 transition space-y-3.5">
                        {{-- Header Row: Best-Matching Field and Action Button --}}
                        <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3">
                            <div class="space-y-1.5 flex-1 min-w-0">
                                <div class="flex items-center gap-2 flex-wrap">
                                    <span class="sim-theme-badge-pill inline-flex items-center gap-1 px-2.5 py-0.5 rounded-md text-[11px] font-semibold border">
                                        <span class="sim-theme-accent font-bold">🎯 Best Match:</span> {{ $item['best_matching_field'] }}
                                    </span>
                                </div>

                                <a href="{{ route('repository.show', $item['research']->id) }}" target="_blank" 
                                   class="sim-theme-title-link font-extrabold transition leading-snug block pt-0.5">
                                    {{ $item['research']->title }}
                                </a>
                            </div>

                            <a href="{{ route('repository.show', $item['research']->id) }}" target="_blank" 
                               class="sim-theme-secondary-btn w-full sm:w-auto text-center justify-center px-3.5 py-2 font-bold text-xs rounded-xl transition inline-flex items-center gap-1.5 shrink-0">
                                <span>View Manuscript</span>
                                <span>→</span>
                            </a>
                        </div>

                        {{-- Important Differences --}}
                        <div class="sim-theme-subtle border rounded-xl p-3 sm:p-3.5 space-y-1">
                            <div class="flex items-center gap-1.5 text-xs font-bold sim-theme-heading">
                                <svg class="w-3.5 h-3.5 sim-theme-muted shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>
                                </svg>
                                <span>Important Differences</span>
                            </div>
                            <div class="sim-theme-diff-body text-xs sim-theme-text leading-relaxed font-normal">
                                {!! Str::markdown($item['differences_explanation']) !!}
                            </div>
                        </div>

                        {{-- Metadata --}}
                        <div class="pt-2 border-t sim-theme-border flex items-center gap-2.5 text-xs sim-theme-muted flex-wrap">
                            <span>Authors: <strong class="sim-theme-heading font-semibold">{{ $item['research']->authors }}</strong></span>
                            <span>·</span>
                            <span>Year: <strong class="sim-theme-heading font-semibold font-mono">{{ $item['research']->year }}</strong></span>
                            @if($item['research']->category)
                                <span>·</span>
                                <span class="sim-theme-badge-pill px-2 py-0.5 border rounded text-[11px] font-semibold">
                                    {{ $item['research']->category->name }}
                                </span>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @elseif(isset($results))
        <div class="sim-theme-surface rounded-2xl border p-8 text-center space-y-2">
            <div class="w-10 h-10 rounded-full bg-emerald-500/15 text-emerald-600 border border-emerald-500/30 flex items-center justify-center mx-auto text-base font-bold">
                ✓
            </div>
            <h3 class="font-bold text-sm sim-theme-heading">No Similar Manuscripts Found</h3>
            <p class="text-xs sim-theme-muted max-w-md mx-auto leading-relaxed">
                High originality detected. Both textual keyword overlap and Sentence Transformer semantic analysis did not find overlapping research studies in the repository.
            </p>
        </div>
    @endif
</div>

<script>
    function clearField(fieldId) {
        const el = document.getElementById(fieldId);
        if (el) {
            el.value = '';
            el.focus();
            updateSimCounters();
        }
    }

    function updateSimCounters() {
        const queryInput = document.getElementById('query');
        const queryClearBtn = document.getElementById('queryClearBtn');
        const queryCharCount = document.getElementById('queryCharCount');
        const queryWordCount = document.getElementById('queryWordCount');
        if (queryInput) {
            const val = queryInput.value;
            const len = val.length;
            const words = val.trim().length > 0 ? val.trim().split(/\s+/).filter(Boolean).length : 0;
            if (queryCharCount) queryCharCount.textContent = len + (len === 1 ? ' char' : ' chars');
            if (queryWordCount) queryWordCount.textContent = words + (words === 1 ? ' word' : ' words');
            if (queryClearBtn) queryClearBtn.style.display = len > 0 ? 'inline-flex' : 'none';
        }
    }

    const simQueryInput = document.getElementById('query');
    if (simQueryInput) {
        simQueryInput.addEventListener('input', updateSimCounters);
    }

    document.addEventListener('DOMContentLoaded', updateSimCounters);
    updateSimCounters();

    // Proactive AI Wake-up & Heartbeat: Keeps Render AI service awake ONLY while user is on this similarity page
    (function initAIKeepAlive() {
        const aiUrl = @json(config('services.ai.url', 'https://capstone-ai-fqz3.onrender.com'));
        const warmupRoute = '{{ route("ai.warmup") }}';

        function pingAI() {
            if (aiUrl) {
                try {
                    fetch(aiUrl.replace(/\/$/, '') + '/', { mode: 'no-cors', cache: 'no-cache' }).catch(function() {});
                } catch (e) {}
            }
            try {
                fetch(warmupRoute, { cache: 'no-cache' }).catch(function() {});
            } catch (e) {}
        }

        // 1. Immediate wake-up ping upon opening the similarity page
        pingAI();

        // 2. Heartbeat every 3.5 minutes (210,000 ms) to keep AI awake while user remains on this page
        const heartbeatInterval = setInterval(pingAI, 210000);

        // 3. Re-ping when tab becomes visible again
        document.addEventListener('visibilitychange', function() {
            if (!document.hidden) {
                pingAI();
            }
        });

        // 4. Clean up interval when navigating away so Render can sleep naturally after 15 mins
        window.addEventListener('beforeunload', function() {
            clearInterval(heartbeatInterval);
        });
    })();
</script>
@endsection
