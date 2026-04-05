@extends('layouts.facescore')

@section('content')
<div id="facescore-app" class="relative min-h-screen overflow-x-hidden">
    <div class="pointer-events-none fixed inset-0 bg-[radial-gradient(ellipse_80%_50%_at_50%_-20%,rgba(99,102,241,0.18),transparent)]"></div>
    <div class="pointer-events-none fixed inset-0 bg-[radial-gradient(ellipse_60%_40%_at_100%_50%,rgba(34,211,238,0.06),transparent)]"></div>

    <header class="relative z-10 border-b border-white/[0.08] bg-fs-bg/85 backdrop-blur-md">
        <div class="mx-auto flex max-w-5xl items-center justify-center px-5 py-6 sm:px-7 sm:py-7">
            <div class="flex w-full max-w-3xl items-center gap-5">
                <div class="h-10 w-10 shrink-0 rounded-xl border border-white/[0.11] bg-white/[0.045] shadow-sm shadow-black/20 ring-1 ring-white/[0.06]" aria-hidden="true" title="Logo placeholder"></div>
                <div class="min-w-0 flex-1 text-center sm:text-left">
                    <h1 class="text-xl font-semibold tracking-tight text-white sm:text-2xl">FaceScore AI</h1>
                    <p class="truncate text-sm leading-relaxed text-slate-400/90">Platform-ready profile image scores</p>
                </div>
            </div>
        </div>
    </header>

    <main class="relative z-10 mx-auto max-w-5xl px-5 py-12 sm:px-7 sm:py-16">
        <p id="error-banner" class="mb-8 hidden rounded-2xl border border-red-500/25 bg-red-500/[0.08] px-5 py-3.5 text-sm leading-relaxed text-red-100/95 shadow-sm shadow-red-950/20" role="alert"></p>

        {{-- State 1: Upload --}}
        <div
            id="upload-state"
            class="mx-auto max-w-xl transition-all duration-400 ease-out"
        >
            <div class="fs-glass fs-glass-hover p-9 sm:p-11">
                <div class="text-center">
                    <h2 class="text-2xl font-semibold tracking-tight text-white">Analyze your photo</h2>
                    <p class="mt-3 text-sm leading-relaxed text-slate-400/90">Upload a portrait or headshot. We’ll score how it may perform across major platforms.</p>
                </div>

                <div
                    id="drop-zone"
                    class="group/dz relative mt-9 flex min-h-[208px] cursor-pointer flex-col items-center justify-center rounded-2xl border-2 border-dashed border-white/12 bg-white/[0.025] px-7 py-11 text-center shadow-inner shadow-black/10 transition-all duration-300 ease-out hover:border-indigo-500/45 hover:bg-white/[0.045]"
                >
                    <input type="file" id="image-input" name="image" accept="image/*" class="sr-only" tabindex="-1">
                    <div class="rounded-full bg-indigo-500/[0.14] p-3.5 text-fs-primary shadow-sm shadow-indigo-950/30 ring-1 ring-indigo-500/25 transition-transform duration-300 group-hover/dz:scale-105">
                        <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5" />
                        </svg>
                    </div>
                    <p class="mt-5 text-sm font-medium leading-snug text-slate-200/95">Drag &amp; drop your image here or click to upload</p>
                    <p id="file-label" class="mt-2.5 min-h-[1.25rem] text-xs font-medium text-fs-accent/95"></p>
                    <button
                        type="button"
                        id="choose-btn"
                        class="mt-7 inline-flex min-h-[2.75rem] items-center justify-center rounded-xl border border-white/[0.12] bg-white/[0.055] px-5 py-2.5 text-sm font-medium text-slate-100 shadow-sm shadow-black/25 transition hover:border-fs-accent/45 hover:bg-white/[0.09] hover:text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-fs-accent/55"
                    >
                        Choose Image
                    </button>
                </div>

                <p class="mt-5 text-center text-xs leading-relaxed text-slate-500/90">Your image is processed securely and not stored permanently.</p>

                <button
                    type="button"
                    id="analyze-btn"
                    class="mt-9 flex min-h-[3.25rem] w-full items-center justify-center rounded-xl bg-fs-primary px-6 py-3.5 text-sm font-semibold text-white shadow-glow-indigo shadow-lg shadow-indigo-950/25 transition hover:bg-indigo-400 focus:outline-none focus-visible:ring-2 focus-visible:ring-fs-accent/65 focus-visible:ring-offset-2 focus-visible:ring-offset-fs-bg disabled:cursor-not-allowed disabled:opacity-50"
                >
                    <span id="analyze-label">Analyze Image</span>
                    <span id="analyze-loading" class="hidden items-center gap-2">
                        <svg class="h-5 w-5 animate-spin text-white/90" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        Analyzing…
                    </span>
                </button>
            </div>
        </div>

        {{-- State 2: Results --}}
        <div
            id="results-state"
            class="hidden opacity-0 translate-x-8 transition-all duration-500 ease-out"
        >
            <div class="grid gap-9 lg:grid-cols-2 lg:items-start lg:gap-10">
                <div class="fs-glass fs-glass-hover overflow-hidden p-7 sm:p-9">
                    <h2 class="text-xs font-semibold uppercase tracking-[0.18em] text-slate-400/90">Preview</h2>
                    <div class="mx-auto mt-6 flex h-[284px] w-[284px] shrink-0 items-center justify-center overflow-hidden rounded-full border border-indigo-500/25 bg-black/35 shadow-preview-avatar ring-1 ring-cyan-400/15">
                        <img id="result-image" src="" alt="Your uploaded image" class="block h-full w-full object-cover object-center">
                    </div>
                </div>

                <div class="space-y-6">
                    <div class="flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <h2 class="text-xl font-semibold tracking-tight text-white sm:text-[1.35rem]">Platform scores</h2>
                            <p class="mt-2 text-sm leading-relaxed text-slate-400/90">AI-style readouts for LinkedIn, X, and Facebook.</p>
                        </div>
                        <button
                            type="button"
                            id="try-again-btn"
                            class="inline-flex min-h-[2.75rem] shrink-0 items-center justify-center rounded-xl border border-white/[0.12] bg-white/[0.055] px-5 py-2.5 text-sm font-medium text-slate-100 shadow-sm shadow-black/20 transition hover:border-fs-accent/45 hover:bg-white/[0.09] hover:text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-fs-accent/55"
                        >
                            Try Another Image
                        </button>
                    </div>

                    <div id="platform-cards" class="space-y-5"></div>
                </div>
            </div>
        </div>
    </main>
</div>
@endsection
