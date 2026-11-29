<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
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
    </style>
</head>
<body>
    
    <section class="relative min-h-screen flex items-center justify-center bg-cover bg-center bg-no-repeat"
        style="background-image: url('./img/bgtb.webp');">

        <div class="absolute inset-0 bg-black/60"></div>

        <div class="relative z-10 w-full max-w-2xl mx-4 bg-white rounded-2xl p-10 shadow-2xl">

        <h1 class="text-center text-gray-800 text-3xl font-bold mb-10 tracking-wide">
                Halo! Selamat datang di web prediksi nilai SNBT dan SNBP
            </h1>

         <div class=" justify-center gap-6">

          <a href="#" class="block group">
                    <div class="w-42 h-32 bg-blue-500 rounded-xl flex flex-col items-center justify-center shadow-lg transform group-hover:scale-105 transition-all duration-300">
                        <span class="text-white text-2xl font-bold">SNBT</span>
                    </div>
                </a>  
            <br>
            <a href="index.php" class="block group" onclick="if(!event.ctrlKey && !event.metaKey && !event.shiftKey && window.showLoadingOverlay){ window.showLoadingOverlay('Membuka pilihan jurusan...', 'Mohon tunggu sebentar'); }">
                    <div class="w-42 h-32 bg-blue-500 rounded-xl flex flex-col items-center justify-center shadow-lg transform group-hover:scale-105 transition-all duration-300">
                        <span class="text-white text-2xl font-bold">SNBP</span>
                    </div>
                </a>
    <?php include __DIR__ . '/components/loading.php'; ?>
</body>
</html>