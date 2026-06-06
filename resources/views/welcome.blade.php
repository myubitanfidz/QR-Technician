<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Building Care System - Ariobimo</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gray-50 text-gray-900">

    <div class="relative overflow-hidden bg-white h-[40vh] flex items-center justify-center text-center px-6">
        <div class="z-10">
            <h1 class="text-3xl font-extrabold tracking-tight text-gray-900 sm:text-5xl">
                Building Care <span class="text-blue-600">System</span>
            </h1>
            <p class="mt-4 text-lg text-gray-500 max-w-2xl mx-auto">
                Sistem Manajemen Pemeliharaan dan Pelaporan Kerusakan Gedung Ariobimo Sentral
            </p>
        </div>
        <div class="absolute top-0 right-0 -mt-20 -mr-20 w-64 h-64 bg-blue-100 rounded-full blur-3xl opacity-50"></div>
        <div class="absolute bottom-0 left-0 -mb-20 -ml-20 w-64 h-64 bg-green-100 rounded-full blur-3xl opacity-50"></div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 max-w-4xl mx-auto px-6 -mt-16 relative z-20">
        
        <div onclick="alert('Silakan gunakan aplikasi kamera HP Anda untuk men-scan stiker QR Code yang tertempel pada fisik mesin untuk melihat data teknis.')" 
             class="group cursor-pointer p-8 bg-white rounded-3xl shadow-xl border border-gray-100 hover:border-green-500 transition-all duration-300">
            <div class="flex flex-col items-center text-center">
                <div class="p-4 bg-green-100 rounded-2xl mb-4 group-hover:scale-110 transition-transform text-green-600">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"></path>
                    </svg>
                </div>
                <h2 class="font-bold text-xl mb-2 text-gray-800">Lapor Kerusakan</h2>
                <p class="text-sm text-gray-500 mb-4">
                    Klik untuk petunjuk atau langsung arahkan kamera ke <strong>QR Code</strong> di mesin.
                </p>
                <span class="inline-flex items-center px-4 py-2 bg-green-600 text-white rounded-full text-xs font-bold uppercase tracking-widest shadow-md group-hover:bg-green-700 transition">
                    Mulai Scan
                </span>
            </div>
        </div>

        <a href="{{ route('dashboard') }}" class="group p-8 bg-white rounded-3xl shadow-xl border border-gray-100 hover:border-blue-500 transition-all duration-300">
            <div class="flex flex-col items-center text-center">
                <div class="p-4 bg-blue-100 rounded-2xl mb-4 group-hover:scale-110 transition-transform">
                    <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                    </svg>
                </div>
                <h2 class="font-bold text-xl mb-2 text-gray-800 group-hover:text-blue-600">Portal Teknisi</h2>
                <p class="text-sm text-gray-500 mb-4">
                    Masuk ke sistem untuk manajemen aset, update status perbaikan, dan tindak lanjut laporan.
                </p>
                <div class="flex items-center text-blue-600 font-bold text-sm">
                    Masuk ke Dashboard 
                    <svg class="w-4 h-4 ml-1 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </div>
            </div>
        </a>

    </div>

    <div class="max-w-4xl mx-auto px-6 py-16">
        <div class="text-center">
            <h3 class="text-gray-400 text-xs font-bold uppercase tracking-[0.2em] mb-8">Cara Kerja Sistem</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div>
                    <div class="text-blue-600 font-black text-2xl mb-2">01.</div>
                    <p class="text-sm text-gray-600 font-semibold">Scan QR Code pada label mesin</p>
                </div>
                <div>
                    <div class="text-blue-600 font-black text-2xl mb-2">02.</div>
                    <p class="text-sm text-gray-600 font-semibold">Lihat data teknis & isi form laporan</p>
                </div>
                <div>
                    <div class="text-blue-600 font-black text-2xl mb-2">03.</div>
                    <p class="text-sm text-gray-600 font-semibold">Teknisi menerima notifikasi perbaikan</p>
                </div>
            </div>
        </div>
    </div>

    <footer class="text-center py-10 border-t border-gray-100">
        <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest">
            &copy; 2024 Ariobimo Sentral - Building Care Management
        </p>
    </footer>

</body>
</html>