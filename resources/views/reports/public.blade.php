<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Lapor Kerusakan - Building Care</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { -webkit-tap-highlight-color: transparent; font-family: sans-serif; }
        input, textarea { font-size: 16px !important; } /* Mencegah auto-zoom iPhone */
    </style>
</head>
<body class="bg-slate-50 antialiased">

    <div class="sticky top-0 z-50 bg-blue-600 px-6 py-4 shadow-md flex items-center justify-between rounded-b-3xl">
        <div>
            <h1 class="text-lg font-bold text-white leading-tight">Lapor Kerusakan</h1>
            <p class="text-[10px] text-blue-100 uppercase tracking-widest font-semibold">Ariobimo Sentral System</p>
        </div>
        <div class="bg-white/20 p-2 rounded-xl">
            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"></path></svg>
        </div>
    </div>

    <main class="max-w-md mx-auto p-4 space-y-4">
        <div class="bg-white rounded-[2.5rem] p-6 shadow-sm border border-slate-100">
            <div class="flex justify-between items-center mb-4">
                <span class="bg-blue-100 text-blue-700 text-[10px] font-black px-3 py-1 rounded-full uppercase">{{ $unit->category->name }}</span>
                <span class="text-[10px] font-mono text-slate-400">ID: {{ substr($unit->uuid, 0, 8) }}</span>
            </div>
            <h2 class="text-2xl font-black text-slate-800 mb-1">{{ $unit->name }}</h2>
            <p class="text-sm text-slate-500 flex items-center mb-6">
                <svg class="w-4 h-4 mr-1 text-red-500" fill="currentColor" viewBox="0 0 20 20"><path d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z"/></svg>
                {{ $unit->location->name }}
            </p>

            <div class="bg-slate-50 rounded-2xl p-4 grid grid-cols-2 gap-4">
                @foreach($unit->technical_data as $label => $value)
                <div>
                    <p class="text-[9px] text-slate-400 uppercase font-bold tracking-tighter">{{ $label }}</p>
                    <p class="text-xs font-bold text-slate-700">{{ $value }}</p>
                </div>
                @endforeach
            </div>
        </div>

        <div class="bg-white rounded-[2.5rem] p-7 shadow-sm border border-slate-100">
            <h3 class="text-lg font-black text-slate-800 mb-6">Detail Kerusakan</h3>

            @if(session('success'))
                <div class="mb-6 p-4 bg-emerald-50 border border-emerald-100 text-emerald-700 rounded-2xl text-sm flex items-center gap-3 animate-bounce">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"/></svg>
                    Laporan Berhasil Terkirim!
                </div>
            @endif

            <form action="{{ route('report.submit', $unit->uuid) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                <div>
                    <label class="text-[11px] font-bold text-slate-400 uppercase ml-1 mb-2 block">Nama Pelapor</label>
                    <input type="text" name="reporter_name" required placeholder="Masukkan nama Anda" 
                        class="w-full h-14 px-5 bg-slate-50 border-none rounded-2xl focus:ring-4 focus:ring-blue-100 transition text-slate-700">
                </div>

                <div>
                    <label class="text-[11px] font-bold text-slate-400 uppercase ml-1 mb-2 block">Deskripsi Masalah</label>
                    <textarea name="description" rows="4" required placeholder="Apa yang rusak?" 
                        class="w-full p-5 bg-slate-50 border-none rounded-2xl focus:ring-4 focus:ring-blue-100 transition text-slate-700"></textarea>
                </div>

                <div>
                    <label class="text-[11px] font-bold text-slate-400 uppercase ml-1 mb-2 block">Foto (Opsional)</label>
                    <label class="flex flex-col items-center justify-center w-full h-32 border-2 border-slate-200 border-dashed rounded-3xl bg-slate-50 active:bg-slate-100 transition cursor-pointer">
                        <div class="flex flex-col items-center justify-center text-slate-400">
                            <svg class="w-8 h-8 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            <p class="text-[10px] font-bold uppercase">Ambil Foto</p>
                        </div>
                        <input type="file" name="photo" accept="image/*" capture="environment" class="hidden" />
                    </label>
                </div>

                <button type="submit" class="w-full h-16 bg-blue-600 text-white font-black rounded-3xl shadow-xl shadow-blue-200 active:scale-95 transition-all">
                    KIRIM LAPORAN SEKARANG
                </button>
            </form>
        </div>
    </main>
</body>
</html>