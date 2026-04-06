const csrf = () => document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';

function showError(message) {
    const el = document.getElementById('error-banner');
    if (!el) return;
    el.textContent = message;
    el.classList.remove('hidden');
}

function hideError() {
    const el = document.getElementById('error-banner');
    if (!el) return;
    el.classList.add('hidden');
    el.textContent = '';
}

function setDropHighlight(on) {
    const dz = document.getElementById('drop-zone');
    if (!dz) return;
    dz.classList.toggle('border-fs-accent', on);
    dz.classList.toggle('bg-fs-accent/5', on);
    dz.classList.toggle('shadow-glow-cyan', on);
    dz.classList.toggle('ring-1', on);
    dz.classList.toggle('ring-fs-accent/30', on);
}

function renderPlatformCards(platforms) {
    const container = document.getElementById('platform-cards');
    if (!container) return;
    container.innerHTML = platforms
        .map(
            (p) => `
        <article class="fs-glass fs-glass-hover p-7 transition-transform duration-300 hover:-translate-y-0.5">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <h3 class="text-[0.9375rem] font-semibold tracking-tight text-white">${escapeHtml(p.name)}</h3>
                <div class="flex items-baseline gap-1.5">
                    <span class="text-4xl font-bold tracking-tight text-fs-accent">${escapeHtml(String(p.score))}</span>
                    <span class="text-sm text-slate-500/90">/10</span>
                </div>
            </div>
            <p class="mt-4 text-sm leading-relaxed text-slate-300/95">${escapeHtml(p.insight)}</p>
            <div class="mt-5 border-t border-white/[0.09] pt-5">
                <p class="text-xs font-semibold uppercase tracking-[0.14em] text-slate-500/90">Tips</p>
                <ul class="mt-2.5 list-disc space-y-2 pl-5 text-sm leading-relaxed text-slate-400/95">
                    ${p.tips.map((t) => `<li>${escapeHtml(t)}</li>`).join('')}
                </ul>
            </div>
        </article>
    `
        )
        .join('');
}

function escapeHtml(str) {
    return str
        .replaceAll('&', '&amp;')
        .replaceAll('<', '&lt;')
        .replaceAll('>', '&gt;')
        .replaceAll('"', '&quot;');
}

document.addEventListener('DOMContentLoaded', () => {
    const root = document.getElementById('facescore-app');
    if (!root) return;

    const uploadState = document.getElementById('upload-state');
    const resultsState = document.getElementById('results-state');
    const dropZone = document.getElementById('drop-zone');
    const fileInput = document.getElementById('image-input');
    const chooseBtn = document.getElementById('choose-btn');
    const analyzeBtn = document.getElementById('analyze-btn');
    const analyzeLabel = document.getElementById('analyze-label');
    const analyzeLoading = document.getElementById('analyze-loading');
    const fileLabel = document.getElementById('file-label');
    const resultImage = document.getElementById('result-image');
    const tryAgainBtn = document.getElementById('try-again-btn');

    if (
        !uploadState ||
        !resultsState ||
        !dropZone ||
        !fileInput ||
        !chooseBtn ||
        !analyzeBtn ||
        !analyzeLabel ||
        !analyzeLoading ||
        !fileLabel ||
        !resultImage ||
        !tryAgainBtn
    ) {
        return;
    }

    let selectedFile = null;

    const updateFileLabel = () => {
        if (selectedFile) {
            fileLabel.textContent = selectedFile.name;
        } else {
            fileLabel.textContent = '';
        }
    };

    const setAnalyzing = (on) => {
        analyzeBtn.disabled = on;
        analyzeLabel.classList.toggle('hidden', on);
        analyzeLoading.classList.toggle('hidden', !on);
        analyzeLoading.classList.toggle('flex', on);
    };

    chooseBtn.addEventListener('click', (e) => {
        e.stopPropagation();
        fileInput.click();
    });

    dropZone.addEventListener('click', () => fileInput.click());

    fileInput.addEventListener('change', () => {
        const f = fileInput.files?.[0];
        selectedFile = f ?? null;
        updateFileLabel();
        hideError();
    });

    ['dragenter', 'dragover'].forEach((ev) => {
        dropZone.addEventListener(ev, (e) => {
            e.preventDefault();
            e.stopPropagation();
            setDropHighlight(true);
        });
    });

    ['dragleave', 'drop'].forEach((ev) => {
        dropZone.addEventListener(ev, (e) => {
            e.preventDefault();
            e.stopPropagation();
            setDropHighlight(false);
        });
    });

    dropZone.addEventListener('drop', (e) => {
        const dt = e.dataTransfer;
        const f = dt?.files?.[0];
        if (!f || !f.type.startsWith('image/')) {
            showError('Please drop an image file (JPEG, PNG, GIF, or WebP).');
            return;
        }
        selectedFile = f;
        try {
            const dataTransfer = new DataTransfer();
            dataTransfer.items.add(f);
            fileInput.files = dataTransfer.files;
        } catch {
            // File assignment may fail in some browsers; selectedFile still drives upload
        }
        updateFileLabel();
        hideError();
    });

    const showResults = (data) => {
        resultImage.src = data.preview_url;
        renderPlatformCards(data.platforms);
        uploadState.classList.add('opacity-0', 'translate-y-3', 'pointer-events-none');
        window.setTimeout(() => {
            uploadState.classList.add('hidden');
            resultsState.classList.remove('hidden');
            requestAnimationFrame(() => {
                resultsState.classList.remove('opacity-0', 'translate-x-8');
                resultsState.classList.add('opacity-100', 'translate-x-0');
            });
        }, 400);
    };

    const resetToUpload = () => {
        hideError();
        resultsState.classList.remove('opacity-100', 'translate-x-0');
        resultsState.classList.add('opacity-0', 'translate-x-8');
        window.setTimeout(() => {
            resultsState.classList.add('hidden');
            uploadState.classList.remove('hidden');
            requestAnimationFrame(() => {
                uploadState.classList.remove('opacity-0', 'translate-y-3', 'pointer-events-none');
            });
        }, 350);

        selectedFile = null;
        fileInput.value = '';
        resultImage.removeAttribute('src');
        updateFileLabel();
        setAnalyzing(false);
    };

    analyzeBtn.addEventListener('click', async () => {
        hideError();
        if (!selectedFile) {
            showError('Choose an image first, then tap Analyze Image.');
            return;
        }

        const formData = new FormData();
        formData.append('image', selectedFile);

        setAnalyzing(true);
        try {
            const res = await fetch('/analyze', {
                method: 'POST',
                headers: {
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': csrf(),
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: formData,
            });

            const data = await res.json().catch(() => ({}));

            if (!res.ok) {
                const msg =
                    data.message ||
                    (data.errors?.image?.[0] ?? 'Something went wrong. Please try another image.');
                showError(typeof msg === 'string' ? msg : 'Upload failed.');
                setAnalyzing(false);
                return;
            }

            showResults(data);
        } catch {
            showError('Network error. Check your connection and try again.');
        } finally {
            setAnalyzing(false);
        }
    });

    tryAgainBtn.addEventListener('click', () => resetToUpload());

    const faceMesh = new FaceMesh({
        locateFile: (file) => {
          return `https://cdn.jsdelivr.net/npm/@mediapipe/face_mesh/${file}`;
        }
      });

      faceMesh.onResults((results) => {
        console.log("RESULTS:", results);
      
        if (results.multiFaceLandmarks) {
          console.log("LANDMARKS:", results.multiFaceLandmarks[0]);
        } else {
          console.log("No face detected");
        }
      });

      async function analyzeImage(imgElement) {
        await faceMesh.send({ image: imgElement });
      }

      document.getElementById("image-input").addEventListener("change", (e) => {
        const file = e.target.files[0];
      
        const img = new Image();
        img.src = URL.createObjectURL(file);
      
        img.onload = async () => {
          document.getElementById("result-image").src = img.src;
          await analyzeImage(img);
        };
      });
});
