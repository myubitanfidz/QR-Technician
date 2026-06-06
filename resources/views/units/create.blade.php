<script src="https://cdn.tailwindcss.com"></script>

<div class="max-w-2xl mx-auto p-6 bg-gray-50 min-h-screen">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Pendaftaran Mesin Baru</h1>
        <a href="{{ route('dashboard') }}" class="text-sm text-gray-500 hover:underline">Batal</a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded mb-4 text-sm font-bold">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('units.store') }}" method="POST" class="space-y-4 bg-white p-6 rounded-xl shadow-sm border">
        @csrf
        
        <div>
            <label class="block text-sm font-medium text-gray-700">Nama Mesin/Alat</label>
            <input type="text" name="name" required placeholder="Contoh: AC Split Resepsionis" class="w-full p-2 border rounded-md mt-1 focus:ring-blue-500 outline-none">
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700">Kategori</label>
                <div class="flex gap-2 mt-1">
                    <select name="category_id" class="flex-1 p-2 border rounded-md outline-none">
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                    <button type="button" onclick="toggleModal('modal-category')" class="bg-blue-50 text-blue-600 px-3 rounded-md font-bold hover:bg-blue-100 transition">+</button>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Lokasi/Lantai</label>
                <div class="flex gap-2 mt-1">
                    <select name="location_id" class="flex-1 p-2 border rounded-md outline-none">
                        @foreach($locations as $loc)
                            <option value="{{ $loc->id }}">{{ $loc->name }}</option>
                        @endforeach
                    </select>
                    <button type="button" onclick="toggleModal('modal-location')" class="bg-blue-50 text-blue-600 px-3 rounded-md font-bold hover:bg-blue-100 transition">+</button>
                </div>
            </div>
        </div>

        <div class="pt-4 border-t">
            <label class="block text-sm font-bold text-gray-700 mb-2">Spesifikasi Teknis</label>
            <div id="spec-container" class="space-y-2">
                <div class="flex gap-2">
                    <input type="text" name="spec_labels[]" placeholder="Label (misal: Watt)" class="flex-1 p-2 border rounded-md text-sm">
                    <input type="text" name="spec_values[]" placeholder="Nilai (misal: 400W)" class="flex-1 p-2 border rounded-md text-sm">
                </div>
            </div>
            <button type="button" id="add-spec" class="mt-3 text-sm text-blue-600 hover:font-bold">+ Tambah Baris Spek</button>
        </div>

        <button type="submit" class="w-full bg-blue-600 text-white font-bold py-3 rounded-lg shadow-lg hover:bg-blue-700 transition pt-6">
            Simpan & Generate QR Code
        </button>
    </form>
</div>

<div id="modal-category" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
    <div class="bg-white p-6 rounded-xl w-full max-w-xs shadow-2xl">
        <h3 class="font-bold text-gray-800 mb-4">Kategori Baru</h3>
        <form action="{{ route('categories.store') }}" method="POST">
            @csrf
            <input type="text" name="name" required class="w-full border p-2 rounded mb-4" placeholder="Nama (Misal: Listrik)">
            <div class="flex justify-end gap-2">
                <button type="button" onclick="toggleModal('modal-category')" class="text-gray-400 text-sm">Batal</button>
                <button type="submit" class="bg-blue-600 text-white px-4 py-1 rounded text-sm font-bold">Simpan</button>
            </div>
        </form>
    </div>
</div>

<div id="modal-location" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
    <div class="bg-white p-6 rounded-xl w-full max-w-xs shadow-2xl">
        <h3 class="font-bold text-gray-800 mb-4">Lantai/Lokasi Baru</h3>
        <form action="{{ route('locations.store') }}" method="POST">
            @csrf
            <input type="text" name="name" required class="w-full border p-2 rounded mb-4" placeholder="Nama (Misal: Lantai 10)">
            <div class="flex justify-end gap-2">
                <button type="button" onclick="toggleModal('modal-location')" class="text-gray-400 text-sm">Batal</button>
                <button type="submit" class="bg-blue-600 text-white px-4 py-1 rounded text-sm font-bold">Simpan</button>
            </div>
        </form>
    </div>
</div>

<script>
    function toggleModal(id) {
        document.getElementById(id).classList.toggle('hidden');
    }

    document.getElementById('add-spec').addEventListener('click', function() {
        const container = document.getElementById('spec-container');
        const div = document.createElement('div');
        div.className = 'flex gap-2';
        div.innerHTML = `
            <input type="text" name="spec_labels[]" placeholder="Label" class="flex-1 p-2 border rounded-md text-sm">
            <input type="text" name="spec_values[]" placeholder="Nilai" class="flex-1 p-2 border rounded-md text-sm">
        `;
        container.appendChild(div);
    });
</script>