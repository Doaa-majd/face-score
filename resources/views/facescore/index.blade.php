@extends('layouts.facescore')

@section('content')
<div id="facescore-app" class="relative min-h-screen overflow-x-hidden">
    <div class="pointer-events-none fixed inset-0 bg-[radial-gradient(ellipse_80%_50%_at_50%_-20%,rgba(99,102,241,0.18),transparent)]"></div>
    <div class="pointer-events-none fixed inset-0 bg-[radial-gradient(ellipse_60%_40%_at_100%_50%,rgba(34,211,238,0.06),transparent)]"></div>

    <header class="relative z-10 border-b border-white/[0.06] bg-fs-bg/80 backdrop-blur-md">
        <div class="mx-auto flex max-w-5xl items-center justify-center px-4 py-5 sm:px-6">
            <div class="flex w-full max-w-3xl items-center gap-4">
                <div class="h-10 w-10 shrink-0 rounded-xl border border-white/10 bg-white/[0.04]" aria-hidden="true" title="Logo placeholder"></div>
                <div class="min-w-0 flex-1 text-center sm:text-left">
                    <h1 class="text-lg font-semibold tracking-tight text-white sm:text-xl">FaceScore AI</h1>
                    <p class="truncate text-sm text-slate-400">Platform-ready profile image scores</p>
                </div>
            </div>
        </div>
    </header>

    <main class="relative z-10 mx-auto max-w-5xl px-4 py-10 sm:px-6 sm:py-14">
        <p id="error-banner" class="mb-6 hidden rounded-xl border border-red-500/30 bg-red-500/10 px-4 py-3 text-sm text-red-200" role="alert"></p>

        {{-- State 1: Upload --}}
        <div
            id="upload-state"
            class="mx-auto max-w-xl transition-all duration-400 ease-out"
        >
            <div class="fs-glass fs-glass-hover p-8 sm:p-10">
                <div class="text-center">
                    <h2 class="text-xl font-semibold text-white">Analyze your photo</h2>
                    <p class="mt-2 text-sm text-slate-400">Upload a portrait or headshot. We’ll score how it may perform across major platforms.</p>
                </div>

                <div
                    id="drop-zone"
                    class="group/dz relative mt-8 flex min-h-[200px] cursor-pointer flex-col items-center justify-center rounded-xl border-2 border-dashed border-white/15 bg-white/[0.02] px-6 py-10 text-center transition-all duration-300 ease-out hover:border-indigo-500/40 hover:bg-white/[0.04]"
                >
                    <input type="file" id="image-input" name="image" accept="image/*" class="sr-only" tabindex="-1">
                    <div class="rounded-full bg-indigo-500/15 p-3 text-fs-primary ring-1 ring-indigo-500/30 transition-transform duration-300 group-hover/dz:scale-105">
                        <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5" />
                        </svg>
                    </div>
                    <p class="mt-4 text-sm font-medium text-slate-200">Drag &amp; drop your image here or click to upload</p>
                    <p id="file-label" class="mt-2 min-h-[1.25rem] text-xs text-fs-accent"></p>
                    <button
                        type="button"
                        id="choose-btn"
                        class="mt-6 inline-flex items-center justify-center rounded-lg border border-white/15 bg-white/[0.06] px-4 py-2.5 text-sm font-medium text-slate-100 shadow-sm transition hover:border-fs-accent/40 hover:bg-white/[0.1] hover:text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-fs-accent/60"
                    >
                        Choose Image
                    </button>
                </div>

                <p class="mt-4 text-center text-xs text-slate-500">Your image is processed securely and not stored permanently.</p>

                <button
                    type="button"
                    id="analyze-btn"
                    class="mt-8 flex w-full items-center justify-center rounded-xl bg-fs-primary px-5 py-3.5 text-sm font-semibold text-white shadow-glow-indigo transition hover:bg-indigo-400 focus:outline-none focus-visible:ring-2 focus-visible:ring-fs-accent/70 disabled:cursor-not-allowed disabled:opacity-50"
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
            <div class="grid gap-8 lg:grid-cols-2 lg:items-start">
                <div class="fs-glass fs-glass-hover overflow-hidden p-6 sm:p-8">
                    <h2 class="text-sm font-medium uppercase tracking-wider text-slate-400">Preview</h2>
                    <div class="mt-4 overflow-hidden rounded-xl border border-white/10 bg-black/30 ring-1 ring-white/5">
                        <img id="result-image" src="" alt="Your uploaded image" class="mx-auto max-h-[420px] w-full object-contain">
                    </div>
                </div>

                <div class="space-y-5">
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <h2 class="text-xl font-semibold text-white">Platform scores</h2>
                            <p class="mt-1 text-sm text-slate-400">AI-style readouts for LinkedIn, X, and Facebook.</p>
                        </div>
                        <button
                            type="button"
                            id="try-again-btn"
                            class="inline-flex shrink-0 items-center justify-center rounded-xl border border-white/15 bg-white/[0.06] px-4 py-2.5 text-sm font-medium text-slate-100 transition hover:border-fs-accent/40 hover:bg-white/[0.1] hover:text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-fs-accent/60"
                        >
                            Try Another Image
                        </button>
                    </div>

                    <div id="platform-cards" class="space-y-4"></div>
                </div>
            </div>
        </div>
    </main>
</div>
@endsection
