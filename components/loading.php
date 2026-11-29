<style>
    #loading-overlay {
        position: fixed;
        inset: 0;
        z-index: 9999;
        display: none;
        align-items: center;
        justify-content: center;
        background: rgba(0, 0, 0, 0.55);
        backdrop-filter: blur(4px);
    }

    #loading-overlay.active {
        display: flex;
    }

    .loading-card {
        background: #ffffff;
        border-radius: 1rem;
        padding: 1.5rem 2rem;
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.25);
        text-align: center;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 0.75rem;
        max-width: 280px;
        width: 90%;
    }

    .loading-spinner {
        width: 44px;
        height: 44px;
        border: 4px solid #e5e7eb;
        border-top-color: #22c55e;
        border-radius: 50%;
        animation: loading-spin 0.8s linear infinite;
    }

    @keyframes loading-spin {
        to {
            transform: rotate(360deg);
        }
    }

    .loading-title {
        color: #1f2937;
        font-size: 1rem;
        font-weight: 600;
        margin: 0;
    }

    .loading-subtitle {
        color: #6b7280;
        font-size: 0.85rem;
        margin: 0;
    }
</style>

<div id="loading-overlay" aria-hidden="true" role="status">
    <div class="loading-card">
        <div class="loading-spinner"></div>
        <p id="loading-title" class="loading-title">Memuat halaman...</p>
        <p id="loading-subtitle" class="loading-subtitle">Mohon tunggu sebentar</p>
    </div>
</div>

<script>
    window.showLoadingOverlay = function(title, subtitle) {
        var overlay = document.getElementById('loading-overlay');
        if (!overlay) return;
        if (title) document.getElementById('loading-title').textContent = title;
        if (subtitle) document.getElementById('loading-subtitle').textContent = subtitle;
        overlay.classList.add('active');
        overlay.setAttribute('aria-hidden', 'false');
    };

    window.hideLoadingOverlay = function() {
        var overlay = document.getElementById('loading-overlay');
        if (!overlay) return;
        overlay.classList.remove('active');
        overlay.setAttribute('aria-hidden', 'true');
    };

    window.addEventListener('pageshow', function() {
        window.hideLoadingOverlay();
    });
</script>
