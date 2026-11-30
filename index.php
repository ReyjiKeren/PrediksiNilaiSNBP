<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilih Jurusan - Prediksi Nilai SNBP</title>
    <link rel="shortcut icon" href="./img/logo.png" type="image/png">
    <link href="./src/output.css" rel="stylesheet">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <?php include __DIR__ . '/components/vercel_analytics.php'; ?>

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
        }

        @keyframes fadeSlideUp {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .fade-slide-up {
            animation: fadeSlideUp 0.28s ease-out forwards;
        }

        .btn-mulai {
            background-color: #22c55e;
            color: #ffffff;
            border: none;
            border-radius: 0.75rem;
            padding: 0.875rem 2.5rem;
            font-size: 1.05rem;
            font-weight: 700;
            letter-spacing: 0.05em;
            cursor: pointer;
            box-shadow: 0 10px 15px -3px rgba(34, 197, 94, 0.35);
            transition: background-color 0.2s, transform 0.15s;
            width: 100%;
            max-width: 260px;
        }

        .btn-mulai:hover {
            background-color: #16a34a;
            transform: translateY(-1px);
        }

        .btn-mulai:active {
            background-color: #15803d;
            transform: translateY(0);
        }
    </style>
</head>
<body>

    <section class="relative min-h-screen flex items-center justify-center bg-cover bg-center bg-no-repeat"
        style="background-image: url('./img/bgtb.webp');">

        <div class="absolute inset-0 bg-black/60"></div>

        <!-- Bagian Pembuka -->
        <div id="opening-screen" class="relative z-10 w-full max-w-md mx-4 bg-white rounded-2xl p-8 sm:p-10 shadow-2xl text-center fade-slide-up">
            <h1 style="color: #15803d; font-size: 1.5rem; font-weight: 700; letter-spacing: 0.08em; margin: 0;">
                TRACER STUDY
            </h1>

            <div style="margin: 1.5rem auto; display: flex; justify-content: center;">
                <img src="./img/logo.png" alt="Logo SMK Taruna Bangsa"
                    style="width: 120px; height: 120px; object-fit: contain;">
            </div>

            <h2 style="color: #1f2937; font-size: 1.25rem; font-weight: 700; letter-spacing: 0.04em; margin: 0 0 1.75rem 0;">
                SMK TARUNA BANGSA
            </h2>

            <button type="button" id="btn-mulai" class="btn-mulai">
                MULAI
            </button>

            <div style="margin-top: 1.5rem; display: flex; flex-direction: column; align-items: center; gap: 0.2rem;">
                <span style="color: #9ca3af; font-size: 0.7rem; font-weight: 500; letter-spacing: 0.05em; text-transform: uppercase;">Powered by</span>
                <span style="color: #374151; font-size: 0.95rem; font-weight: 600;">RPL 2 26/27</span>
                <span style="color: #9ca3af; font-size: 0.75rem;">&amp;</span>
                <span style="color: #374151; font-size: 0.9rem; font-weight: 500;">Giri Priyono, S.Pd, M.M.</span>
            </div>
        </div>

        <!-- Bagian Pilih Jurusan -->
        <div id="jurusan-screen" class="relative z-10 w-full max-w-2xl mx-4 bg-white rounded-2xl p-6 sm:p-10 shadow-2xl fade-slide-up" style="display: none;">

            <h1 class="text-center text-gray-800 text-2xl sm:text-3xl font-bold mb-6 sm:mb-10 tracking-wide">
                Pilih Jurusan Anda
            </h1>

            <div class="flex flex-wrap justify-center gap-4 sm:gap-6">

                <!-- Link langsung ke nilai.php agar perpindahan halaman instan; pencatatan viewer dikirim asinkron -->
                <a href="nilai.php?jurusan=RPL" data-jurusan="RPL" class="jurusan-link block group shrink-0">
                    <div class="w-28 h-28 sm:w-32 sm:h-32 bg-orange-500 rounded-2xl flex flex-col items-center justify-center shadow-lg transform group-hover:scale-105 transition-all duration-300" style="width: 8rem; height: 8rem; min-width: 8rem; min-height: 8rem;">
                        <span class="text-white text-2xl sm:text-3xl font-bold">RPL</span>
                    </div>
                </a>

                <a href="nilai.php?jurusan=TKR" data-jurusan="TKR" class="jurusan-link block group shrink-0">
                    <div class="w-28 h-28 sm:w-32 sm:h-32 bg-red-500 rounded-2xl flex flex-col items-center justify-center shadow-lg transform group-hover:scale-105 transition-all duration-300" style="width: 8rem; height: 8rem; min-width: 8rem; min-height: 8rem;">
                        <span class="text-white text-2xl sm:text-3xl font-bold">TKR</span>
                    </div>
                </a>

                <a href="nilai.php?jurusan=TITL" data-jurusan="TITL" class="jurusan-link block group shrink-0">
                    <div class="w-28 h-28 sm:w-32 sm:h-32 bg-blue-500 rounded-2xl flex flex-col items-center justify-center shadow-lg transform group-hover:scale-105 transition-all duration-300" style="width: 8rem; height: 8rem; min-width: 8rem; min-height: 8rem;">
                        <span class="text-white text-2xl sm:text-3xl font-bold">TITL</span>
                    </div>
                </a>

                <a href="nilai.php?jurusan=TAV" data-jurusan="TAV" class="jurusan-link block group shrink-0">
                    <div class="w-28 h-28 sm:w-32 sm:h-32 bg-yellow-400 rounded-2xl flex flex-col items-center justify-center shadow-lg transform group-hover:scale-105 transition-all duration-300" style="width: 8rem; height: 8rem; min-width: 8rem; min-height: 8rem;">
                        <span class="text-white text-2xl sm:text-3xl font-bold text-gray-900">TAV</span>
                    </div>
                </a>

            </div>

            <div style="text-align: center; margin-top: 1.75rem;">
                <button type="button" id="btn-kembali-pembuka"
                    style="background: none; border: none; color: #6b7280; font-size: 0.875rem; font-weight: 500; cursor: pointer;">
                    &larr; Kembali
                </button>
            </div>

        </div>

    </section>

    <?php include __DIR__ . '/components/loading.php'; ?>

    <script>
        (function() {
            var openingScreen = document.getElementById('opening-screen');
            var jurusanScreen = document.getElementById('jurusan-screen');
            var btnMulai = document.getElementById('btn-mulai');
            var btnKembali = document.getElementById('btn-kembali-pembuka');

            function showJurusanScreen() {
                if (openingScreen) openingScreen.style.display = 'none';
                if (jurusanScreen) jurusanScreen.style.display = 'block';
            }

            function showOpeningScreen() {
                if (jurusanScreen) jurusanScreen.style.display = 'none';
                if (openingScreen) openingScreen.style.display = 'block';
            }

            if (window.location.hash === '#jurusan') {
                showJurusanScreen();
            }

            if (btnMulai) {
                btnMulai.addEventListener('click', function() {
                    showJurusanScreen();
                    if (history.replaceState) {
                        history.replaceState(null, '', '#jurusan');
                    }
                });
            }

            if (btnKembali) {
                btnKembali.addEventListener('click', function() {
                    showOpeningScreen();
                    if (history.replaceState) {
                        history.replaceState(null, '', window.location.pathname + window.location.search);
                    }
                });
            }
        })();

        document.querySelectorAll('.jurusan-link').forEach(function(link) {
            link.addEventListener('click', function(e) {
                var jurusan = this.getAttribute('data-jurusan');
                if (!jurusan) return;
                if (!e.ctrlKey && !e.metaKey && !e.shiftKey && e.button === 0) {
                    window.showLoadingOverlay('Membuka jurusan ' + jurusan + '...', 'Mohon tunggu sebentar');
                }
                var url = 'catat_viewer.php?jurusan=' + encodeURIComponent(jurusan) + '&async=1';
                if (navigator.sendBeacon) {
                    navigator.sendBeacon(url);
                } else {
                    fetch(url, { method: 'POST', keepalive: true }).catch(function() {});
                }
            });
        });
    </script>

</body>
</html>
