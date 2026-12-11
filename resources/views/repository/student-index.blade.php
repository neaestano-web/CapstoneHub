@extends('layouts.app')
@section('title', 'Research Repository — Student Catalog')

@section('content')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

    .admin-repo-minimal {
        font-family: 'Plus Jakarta Sans', sans-serif;
        color: var(--guest-text-main, #1e293b);
    }

    /* Fixed Non-Moving Repository Header (Sticky Top Bar on Desktop, Non-Sticky Flow on Mobile) */
    .fixed-admin-repo-header {
        position: sticky;
        top: 0;
        z-index: 40;
        margin-top: -36px;
        margin-left: -40px;
        margin-right: -40px;
        padding: 16px 40px 14px 40px;
        background: var(--guest-bg-surface, #ffffff);
        border-bottom: 1px solid var(--guest-border, #e2e8f0);
        box-shadow: 0 4px 16px -2px rgba(0, 0, 0, 0.04);
        transition: background-color 0.25s ease, border-color 0.25s ease;
    }

    @media (max-width: 1023px) {
        .fixed-admin-repo-header {
            position: static;
            margin-top: -24px;
            margin-left: -20px;
            margin-right: -20px;
            padding: 14px 16px;
        }
    }

    /* Minimal Search Box */
    .min-search-box {
        display: flex;
        align-items: center;
        background: var(--guest-bg-input, #f8fafc);
        border: 1px solid var(--guest-border, #e2e8f0);
        border-radius: 12px;
        padding: 3px 4px 3px 12px;
        transition: all 0.2s ease;
    }

    .min-search-box:focus-within {
        background: var(--guest-bg-surface, #ffffff);
        border-color: var(--guest-accent, #0c4233);
        box-shadow: 0 0 0 3px var(--guest-accent-glow, rgba(12, 66, 51, 0.12));
    }

    .min-search-input {
        background: transparent;
        border: none;
        color: var(--guest-text-headings, #0f172a);
        font-weight: 500;
        font-size: 0.8125rem;
        width: 100%;
        min-width: 0;
        outline: none;
    }

    .min-search-input::placeholder {
        color: var(--guest-text-muted, #94a3b8);
    }

    .min-search-btn {
        background: var(--guest-accent, #0c4233);
        color: var(--guest-accent-text, #ffffff);
        padding: 6px 14px;
        border-radius: 9px;
        font-weight: 600;
        font-size: 0.75rem;
        border: none;
        cursor: pointer;
        transition: all 0.15s ease;
        white-space: nowrap;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }

    .min-search-btn:hover {
        filter: brightness(1.08);
    }

    /* Minimal Category Dropdown */
    .min-cat-selector {
        position: relative;
        min-width: 210px;
    }

    @media (max-width: 767px) {
        .min-cat-selector {
            min-width: 0;
            width: 100%;
        }
    }

    .min-cat-btn {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        padding: 6px 12px;
        background: var(--guest-bg-input, #f8fafc);
        border: 1px solid var(--guest-border, #e2e8f0);
        border-radius: 12px;
        cursor: pointer;
        font-size: 0.8125rem;
        font-weight: 600;
        color: var(--guest-text-headings, #334155);
        transition: all 0.15s ease;
        height: 38px;
    }

    .min-cat-btn:hover {
        background: var(--guest-bg-surface, #ffffff);
        border-color: var(--guest-accent, #0c4233);
    }

    .min-cat-dropdown {
        position: absolute;
        top: calc(100% + 4px);
        left: 0;
        right: 0;
        background: var(--guest-bg-surface, #ffffff);
        border: 1px solid var(--guest-border, #e2e8f0);
        border-radius: 12px;
        padding: 4px;
        z-index: 60;
        opacity: 0;
        visibility: hidden;
        transform: translateY(-4px);
        transition: all 0.15s ease;
        max-height: 280px;
        overflow-y: auto;
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.14);
    }

    .min-cat-dropdown.open {
        opacity: 1;
        visibility: visible;
        transform: translateY(0);
    }

    .min-cat-option {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 7px 10px;
        border-radius: 8px;
        text-decoration: none;
        color: var(--guest-text-main, #475569);
        font-size: 0.8125rem;
        font-weight: 500;
        transition: background 0.15s ease;
    }

    .min-cat-option:hover {
        background: var(--guest-bg-input, #f1f5f9);
        color: var(--guest-text-headings, #0f172a);
    }

    .min-cat-option.active {
        background: var(--guest-accent-glow, #ecfdf5);
        color: var(--guest-accent, #065f46);
        font-weight: 700;
    }

    /* Minimal Card Arrangement */
    .min-card {
        background: var(--guest-bg-surface, #ffffff);
        border: 1px solid var(--guest-border, #e2e8f0);
        border-radius: 16px;
        padding: 20px;
        transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        height: 100%;
        box-shadow: var(--guest-card-shadow, 0 1px 3px rgba(0, 0, 0, 0.02));
    }

    .min-card:hover {
        border-color: var(--guest-accent, rgba(16, 185, 129, 0.4));
        box-shadow: 0 8px 20px -4px rgba(12, 66, 51, 0.08);
        transform: translateY(-2px);
    }

    /* Universal Theme Engine Bindings for Light, Warm Sepia & Custom Canvas */
    .admin-repo-minimal .repo-heading { color: var(--guest-text-headings, #0f172a) !important; }
    .admin-repo-minimal .repo-text { color: var(--guest-text-main, #334155) !important; }
    .admin-repo-minimal .repo-muted { color: var(--guest-text-muted, #64748b) !important; }
    .admin-repo-minimal .repo-border { border-color: var(--guest-border, #e2e8f0) !important; }
    .admin-repo-minimal .repo-pill {
        background: var(--guest-bg-input, #f1f5f9) !important;
        border-color: var(--guest-border, #e2e8f0) !important;
        color: var(--guest-text-main, #475569) !important;
    }
    .admin-repo-minimal .repo-accent-btn {
        background: var(--guest-accent, #0c4233) !important;
        color: var(--guest-accent-text, #ffffff) !important;
    }
    .admin-repo-minimal .repo-accent-btn:hover { filter: brightness(1.08); }
    .admin-repo-minimal .repo-empty-box {
        background: var(--guest-bg-surface, #ffffff) !important;
        border-color: var(--guest-border, #e2e8f0) !important;
    }
    .admin-repo-minimal .min-card h3 {
        color: var(--guest-text-headings, #0f172a) !important;
        font-size: calc(0.95rem * var(--guest-font-multiplier, 1));
    }
    .admin-repo-minimal .min-card:hover h3 {
        color: var(--guest-accent, #0c4233) !important;
    }
    .admin-repo-minimal .min-card p {
        color: var(--guest-text-muted, #64748b) !important;
    }
    .admin-repo-minimal .repo-view-link {
        background: var(--guest-bg-input, #ecfdf5) !important;
        color: var(--guest-accent, #065f46) !important;
        border-color: var(--guest-border, #a7f3d0) !important;
    }
    .admin-repo-minimal .repo-view-link:hover {
        background: var(--guest-accent, #0c4233) !important;
        color: var(--guest-accent-text, #ffffff) !important;
        border-color: var(--guest-accent, #0c4233) !important;
    }
</style>

<div class="admin-repo-minimal">
    {{-- COMPLETELY FIXED / STATIONARY TOP HEADER BAR --}}
    <div class="fixed-admin-repo-header">
        <div class="max-w-7xl mx-auto space-y-3">
            {{-- Header Top Bar: Title & Primary Actions --}}
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-2.5 border-b repo-border">
                <div class="space-y-0.5">
                    <div class="flex items-center gap-2 flex-wrap">
                        <h1 class="text-lg sm:text-xl font-extrabold repo-heading tracking-tight">
                            Research Repository
                        </h1>
                        <span class="inline-flex items-center gap-1 px-2 py-0.5 text-[10px] font-bold text-emerald-700 bg-emerald-500/10 border border-emerald-500/25 rounded-md">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                            Student Catalog
                        </span>
                    </div>
                    <p class="text-xs repo-muted font-medium">
                        Browse, search, and inspect all approved capstone manuscripts in the catalog.
                    </p>
                </div>

                <div class="flex items-center gap-2 flex-wrap shrink-0">
                    <span class="repo-pill text-xs font-semibold border px-3 py-1.5 rounded-xl">
                        {{ \App\Models\Research::where('status', 'approved')->count() }} total approved
                    </span>
                    <a href="{{ route('similarity-checker') }}"
                       class="repo-accent-btn inline-flex items-center gap-1.5 px-3.5 py-1.5 text-xs font-bold rounded-xl transition shadow-xs">
                        <span>⚡</span> Similarity Checker ➔
                    </a>
                </div>
            </div>

            {{-- Search & Category Filter Row --}}
            <form action="{{ route('repository.index') }}" method="GET" class="flex flex-col md:flex-row items-stretch md:items-center gap-2.5">
                {{-- Search Box --}}
                <div class="min-search-box flex-1">
                    <div class="text-slate-400 mr-2 shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                    <input type="text" name="query" value="{{ $query }}"
                           placeholder="Search by topic, concept, author, or keywords…"
                           class="min-search-input" autocomplete="off">
                    @if($categoryId)
                        <input type="hidden" name="category" value="{{ $categoryId }}">
                    @endif
                    <button type="submit" class="min-search-btn">
                        Search
                    </button>
                </div>

                {{-- Category Filter --}}
                @php $selectedCategory = $categories->firstWhere('id', $categoryId); @endphp
                <div class="min-cat-selector" id="catSelector">
                    <button type="button" class="min-cat-btn w-full" onclick="toggleCategoryDropdown()">
                        <span class="flex items-center gap-1.5 truncate">
                            <span class="text-slate-400 text-xs">📁</span>
                            <span class="truncate">{{ $selectedCategory->name ?? 'All Categories' }}</span>
                        </span>
                        <svg id="catArrow" class="w-3.5 h-3.5 text-slate-400 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>

                    <div class="min-cat-dropdown" id="catDropdown">
                        <a href="{{ route('repository.index', array_filter(['query' => $query])) }}"
                           class="min-cat-option {{ !$categoryId ? 'active' : '' }}">
                            <span>All Categories</span>
                            <span class="text-[10px] text-slate-400 font-bold bg-slate-100 px-1.5 py-0.5 rounded">{{ \App\Models\Research::where('status', 'approved')->count() }}</span>
                        </a>
                        <div class="h-px bg-slate-100 my-1"></div>
                        @foreach($categories as $category)
                            <a href="{{ route('repository.index', array_filter(['category' => $category->id, 'query' => $query])) }}"
                               class="min-cat-option {{ $categoryId == $category->id ? 'active' : '' }}">
                                <span class="truncate">{{ $category->name }}</span>
                                <span class="text-[10px] text-slate-400 font-bold bg-slate-100 px-1.5 py-0.5 rounded">{{ $category->classified_researches_count }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            </form>

            {{-- Active Filters Indicator --}}
            @if($query || $categoryId)
                <div class="flex items-center justify-between gap-2 pt-2 border-t border-slate-100 text-xs">
                    <div class="flex items-center gap-2 flex-wrap">
                        <span class="text-slate-500 font-semibold text-[11px]">Filtered by:</span>
                        @if($query)
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 bg-slate-100 border border-slate-200 rounded-lg text-slate-800 font-medium text-[11px]">
                                <span>"{{ $query }}"</span>
                                @if(isset($searchMode) && $searchMode === 'semantic')
                                    <span class="text-[9px] text-purple-700 font-bold bg-purple-50 px-1.5 py-0.2 rounded border border-purple-200">Semantic</span>
                                @endif
                            </span>
                        @endif
                        @if($selectedCategory)
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 bg-emerald-50 border border-emerald-200 rounded-lg text-emerald-800 font-medium text-[11px]">
                                📂 {{ $selectedCategory->name }}
                            </span>
                        @endif
                    </div>

                    <a href="{{ route('repository.index') }}" class="text-[11px] font-bold text-slate-500 hover:text-rose-600 transition">
                        Reset filters ✕
                    </a>
                </div>
            @endif
        </div>
    </div>

    {{-- MAIN RESEARCH CARDS CANVAS --}}
    <div class="max-w-7xl mx-auto pt-6 space-y-4">
        @php
            $items = $query ? $researches : ($researches instanceof \Illuminate\Pagination\LengthAwarePaginator ? $researches->items() : $researches);
        @endphp

        {{-- Results Summary Bar --}}
        <div class="flex items-center justify-between text-xs repo-muted pb-1">
            <p class="font-medium">
                Showing <strong class="repo-heading font-bold">{{ count($items) }}</strong> published {{ count($items) === 1 ? 'manuscript' : 'manuscripts' }}
            </p>
            <span class="text-[11px] repo-muted font-medium">Verified Academic Catalog</span>
        </div>

        @if(count($items) === 0)
            <div class="repo-empty-box border border-dashed rounded-2xl p-10 sm:p-12 text-center space-y-2">
                <span class="text-3xl block">🔍</span>
                <h3 class="text-base font-bold repo-heading">No researches found</h3>
                <p class="text-xs repo-muted max-w-sm mx-auto">
                    {{ $query ? 'No approved capstone papers matched your search query. Try different terms or clear filters.' : 'There are no approved capstone papers in this category yet.' }}
                </p>
                @if($query || $categoryId)
                    <div class="pt-2">
                        <a href="{{ route('repository.index') }}" class="repo-pill border inline-flex items-center gap-1.5 px-4 py-1.5 text-xs font-bold rounded-lg transition">
                            Reset Filters
                        </a>
                    </div>
                @endif
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($items as $index => $item)
                    @php
                        $research = is_array($item) ? $item['research'] : $item;
                        $similarity = is_array($item) && isset($item['similarity']) ? $item['similarity'] : null;
                    @endphp
                    <div class="min-card group">
                        <div class="space-y-3">
                            {{-- Top Header Row: Category Badge & Views/Match --}}
                            <div class="flex items-center justify-between gap-2">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 text-[11px] font-bold text-emerald-800 bg-emerald-50 border border-emerald-100 rounded-lg truncate max-w-[170px]" title="{{ $research->category->name ?? 'Uncategorized' }}">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-600 shrink-0"></span>
                                    <span class="truncate">{{ $research->category->name ?? 'Uncategorized' }}</span>
                                </span>

                                <div class="flex items-center gap-2 text-[11px] font-medium shrink-0">
                                    @if($similarity !== null)
                                        <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-purple-50 text-purple-700 border border-purple-100">
                                            ⚡ {{ $similarity }}% Match
                                        </span>
                                    @endif
                                    <span class="text-slate-400 font-medium">
                                        👁️ {{ number_format($research->views_count ?? 0) }}
                                    </span>
                                </div>
                            </div>

                            {{-- Title --}}
                            <a href="{{ route('repository.show', $research->id) }}" class="block">
                                <h3 class="text-[15px] font-bold text-slate-900 group-hover:text-emerald-800 transition-colors leading-snug line-clamp-2">
                                    {{ $research->title }}
                                </h3>
                            </a>

                            {{-- Project Context Snippet --}}
                            <p class="text-xs text-slate-500 leading-relaxed line-clamp-3 font-normal">
                                {{ $research->project_context ?? $research->objectives ?? $research->abstract }}
                            </p>
                        </div>

                        {{-- Card Bottom Footer: Authors, Year & Direct Link --}}
                        <div class="pt-3.5 mt-4 border-t repo-border flex items-center justify-between gap-3 text-xs">
                            <div class="min-w-0 flex items-center gap-1.5 repo-muted truncate" title="{{ $research->authors }}">
                                <span class="repo-muted">👤</span>
                                <span class="font-semibold repo-text truncate text-[11px] max-w-[150px] sm:max-w-[180px]">{{ $research->authors }}</span>
                                <span class="repo-muted text-[10px] shrink-0 font-medium">· {{ $research->year }}</span>
                            </div>

                            <a href="{{ route('repository.show', $research->id) }}"
                               class="repo-view-link inline-flex items-center gap-1 text-[11px] font-bold border px-2.5 py-1 rounded-lg transition shrink-0">
                                <span>View</span>
                                <span>➔</span>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

        {{-- PAGINATION --}}
        @if(!$query && $researches instanceof \Illuminate\Pagination\LengthAwarePaginator && $researches->hasPages())
            <div class="pt-6 pb-8 flex justify-center">
                {{ $researches->links() }}
            </div>
        @endif
    </div>
</div>

<script>
    function toggleCategoryDropdown() {
        const dd = document.getElementById('catDropdown');
        const arrow = document.getElementById('catArrow');
        if (dd) dd.classList.toggle('open');
        if (arrow) arrow.classList.toggle('rotate-180');
    }

    document.addEventListener('click', function(e) {
        const sel = document.getElementById('catSelector');
        if (sel && !sel.contains(e.target)) {
            const dd = document.getElementById('catDropdown');
            const arrow = document.getElementById('catArrow');
            if (dd) dd.classList.remove('open');
            if (arrow) arrow.classList.remove('rotate-180');
        }
    });
</script>
@endsection
