<script src="https://cdn.tailwindcss.com"></script>
<style>
    @media print {
        body * { visibility: hidden; }
        #qr-label, #qr-label * { visibility: visible; }
        #qr-label { position: absolute; left: 0; top: 0; width: 100%; border: none; }
        .no-print { display: none; }
    }
</style>

<div class="max-w-xl mx-auto p-6 bg-gray-50 min-h-screen">
    <div class="no-print mb-4 flex justify-between">
        <a href="{{ route('dashboard') }}" class="text-blue-600 flex items-center gap-1 text-sm font-bold">
            ← Kembali ke Dashboard
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-sm border p-6 mb-6">
        <h1 class="text-2xl font-bold text-gray-800">{{ $unit->name }}</h1>
        <p class="text-sm text-gray-500 mb-4 italic">{{ $unit->category->name }} • {{ $unit->location->name }}</p>

        @if($unit->technical_data)
            <div class="space-y-2 border-t pt-4">
                @foreach($unit->technical_data as $label => $value)
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500">{{ $label }}</span>
                        <span class="font-mono bg-gray-100 px-2 rounded">{{ $value }}</span>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <div id="qr-label" class="bg-white border-2 border-dashed border-gray-300 p-8 rounded-xl text-center">
        <p class="text-xs font-bold text-gray-400 mb-4 uppercase tracking-widest">Scan to Report Issues</p>
        
        <div id="qr-container" class="flex justify-center mb-4 p-2 bg-white inline-block mx-auto">
            {!! QrCode::size(200)->margin(1)->generate(route('report.public', $unit->uuid)) !!}
        </div>

        <p class="text-lg font-bold text-blue-700 leading-tight">{{ $unit->name }}</p>
        <p class="text-[9px] text-gray-400 mt-2 font-mono uppercase tracking-tighter">{{ $unit->uuid }}</p>
    </div>

    <div class="no-print mt-8 grid grid-cols-2 gap-4">
        <button onclick="downloadQR()" class="bg-blue-600 text-white py-3 rounded-lg font-bold shadow-md flex items-center justify-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
            Download PNG
        </button>
        <button onclick="window.print()" class="bg-gray-800 text-white py-3 rounded-lg font-bold shadow-md flex items-center justify-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
            Cetak Label
        </button>
    </div>
</div>

<script>
    function downloadQR() {
        const svg = document.querySelector('#qr-container svg');
        const svgData = new XMLSerializer().serializeToString(svg);
        const canvas = document.createElement("canvas");
        const ctx = canvas.getContext("2d");
        const img = new Image();

        img.onload = function() {
            // Beri padding sedikit di canvas agar tidak terpotong
            canvas.width = img.width + 20;
            canvas.height = img.height + 20;
            ctx.fillStyle = "white"; // Background putih
            ctx.fillRect(0, 0, canvas.width, canvas.height);
            ctx.drawImage(img, 10, 10);
            
            const pngFile = canvas.toDataURL("image/png");
            const downloadLink = document.createElement("a");
            downloadLink.download = "QR-{{ $unit->name }}.png";
            downloadLink.href = pngFile;
            downloadLink.click();
        };

        // Konversi SVG ke Base64 agar bisa dibaca Image object
        img.src = "data:image/svg+xml;base64," + btoa(unescape(encodeURIComponent(svgData)));
    }
</script>