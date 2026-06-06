<script src="https://cdn.tailwindcss.com"></script>

<div class="bg-gray-100 min-h-screen p-4">
    <div class="max-w-6xl mx-auto">
        
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Panel Kontrol Gedung</h1>
                <p class="text-sm text-gray-500">Selamat datang kembali, Teknisi.</p>
            </div>
            
            <div class="flex gap-2 w-full md:w-auto">
                <a href="{{ route('units.create') }}" class="flex-1 text-center px-4 py-2 bg-blue-600 text-white rounded-lg font-bold text-sm shadow-md hover:bg-blue-700 transition">
                    + Tambah Mesin
                </a>
            </div>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
            <div class="bg-white p-4 rounded-xl shadow-sm border-l-4 border-blue-500">
                <p class="text-gray-400 text-[10px] uppercase font-bold">Total Mesin</p>
                <p class="text-2xl font-black text-gray-800">{{ $units->count() }}</p>
            </div>

            <div onclick="filterStatus('pending')" class="cursor-pointer bg-white p-4 rounded-xl shadow-sm border-l-4 border-yellow-400 hover:bg-yellow-50 transition active:scale-95">
                <p class="text-gray-400 text-[10px] uppercase font-bold text-yellow-600">Pending</p>
                <p class="text-2xl font-black text-gray-800">{{ $tickets->where('status', 'pending')->count() }}</p>
            </div>

            <div onclick="filterStatus('repairing')" class="cursor-pointer bg-white p-4 rounded-xl shadow-sm border-l-4 border-orange-400 hover:bg-orange-50 transition active:scale-95">
                <p class="text-gray-400 text-[10px] uppercase font-bold text-orange-600">Proses</p>
                <p class="text-2xl font-black text-gray-800">{{ $tickets->where('status', 'repairing')->count() }}</p>
            </div>

            <div onclick="filterStatus('resolved')" class="cursor-pointer bg-white p-4 rounded-xl shadow-sm border-l-4 border-green-500 hover:bg-green-50 transition active:scale-95">
                <p class="text-gray-400 text-[10px] uppercase font-bold text-green-600">Selesai</p>
                <p class="text-2xl font-black text-gray-800">{{ $tickets->where('status', 'resolved')->count() }}</p>
            </div>
        </div>

        <div id="filter-info" class="hidden mb-4 flex justify-between items-center bg-blue-50 p-3 rounded-xl border border-blue-100">
            <span class="text-sm text-blue-700 font-medium">Menampilkan status: <span id="status-text" class="font-bold uppercase"></span></span>
            <button onclick="filterStatus('all')" class="text-xs bg-blue-600 text-white px-4 py-1.5 rounded-lg hover:bg-blue-700 font-bold transition">Tampilkan Semua</button>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <div class="lg:col-span-1">
                <h2 class="font-bold text-gray-700 mb-4 flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                    Aset Mesin
                </h2>
                <div class="space-y-3 max-h-[600px] overflow-y-auto no-scrollbar pb-10">
                    @foreach($units as $unit)
                    <a href="{{ route('units.show', $unit->uuid) }}" class="block bg-white p-4 rounded-2xl shadow-sm border border-transparent hover:border-blue-500 transition">
                        <div class="flex justify-between items-start mb-2">
                            <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">{{ $unit->category->name }}</span>
                            <span class="w-2 h-2 rounded-full {{ $unit->status == 'normal' ? 'bg-green-500' : 'bg-red-500 animate-pulse' }}"></span>
                        </div>
                        <h3 class="font-bold text-gray-800 text-sm">{{ $unit->name }}</h3>
                        <p class="text-[10px] text-gray-400">{{ $unit->location->name }}</p>
                    </a>
                    @endforeach
                </div>
            </div>

            <div class="lg:col-span-2">
                <h2 class="font-bold text-gray-700 mb-4 flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                    Laporan Masuk
                </h2>
                <div class="space-y-4" id="tickets-container">
                    @forelse($tickets as $ticket)
                    <div class="ticket-card bg-white p-6 rounded-2xl shadow-sm border border-gray-100 transition-all duration-300" data-status="{{ $ticket->status }}">
                        <div class="flex justify-between items-start mb-4">
                            <div>
                                <h3 class="font-bold text-gray-800">{{ $ticket->unit->name }}</h3>
                                <div class="flex items-center gap-2 mt-1">
                                    <span class="text-[10px] bg-gray-100 text-gray-500 px-2 py-0.5 rounded-md font-bold uppercase">{{ $ticket->unit->location->name }}</span>
                                    <span class="text-[10px] text-gray-400 italic">{{ $ticket->created_at->diffForHumans() }}</span>
                                </div>
                            </div>
                            <span class="px-3 py-1 rounded-full text-[10px] font-bold uppercase 
                                {{ $ticket->status == 'pending' ? 'bg-yellow-100 text-yellow-700' : '' }}
                                {{ $ticket->status == 'repairing' ? 'bg-orange-100 text-orange-700' : '' }}
                                {{ $ticket->status == 'resolved' ? 'bg-green-100 text-green-700' : '' }}">
                                {{ $ticket->status == 'repairing' ? 'Dikerjakan' : $ticket->status }}
                            </span>
                        </div>

                        <p class="text-sm text-gray-600 bg-gray-50 p-3 rounded-xl mb-4 italic border-l-2 border-gray-200">
                            "{{ $ticket->description }}"
                        </p>

                        <div class="flex flex-col sm:flex-row justify-between items-center gap-4 border-t pt-4">
                            <span class="text-[10px] font-bold text-gray-400 uppercase">Pelapor: {{ $ticket->reporter_name }}</span>
                            
                            <form action="{{ route('technician.update', $ticket->id) }}" method="POST" class="flex gap-2 w-full sm:w-auto">
                                @csrf
                                @method('PATCH')
                                <select name="status" class="text-xs border rounded-lg p-2 bg-gray-50 outline-none focus:ring-2 focus:ring-blue-500 transition">
                                    <option value="pending" {{ $ticket->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="repairing" {{ $ticket->status == 'repairing' ? 'selected' : '' }}>Proses</option>
                                    <option value="resolved" {{ $ticket->status == 'resolved' ? 'selected' : '' }}>Selesai</option>
                                </select>
                                <button type="submit" class="bg-gray-800 text-white text-[10px] px-4 py-2 rounded-lg font-bold hover:bg-black transition">Update</button>
                            </form>
                        </div>
                    </div>
                    @empty
                    <div class="bg-white/50 border-2 border-dashed border-gray-200 p-10 rounded-2xl text-center">
                        <p class="text-gray-400 text-xs font-medium">Semua laporan telah diselesaikan.</p>
                    </div>
                    @endforelse
                </div>
            </div>

        </div>
    </div>
</div>

<style>
    /* Menyembunyikan scrollbar tapi tetap bisa scroll */
    .no-scrollbar::-webkit-scrollbar { display: none; }
    .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
</style>

<script>
    /**
     * Fungsi untuk memfilter kartu tiket berdasarkan status
     * @param {string} status - Status yang ingin ditampilkan (pending, repairing, resolved, all)
     */
    function filterStatus(status) {
        const cards = document.querySelectorAll('.ticket-card');
        const filterInfo = document.getElementById('filter-info');
        const statusText = document.getElementById('status-text');

        cards.forEach(card => {
            // Jika memilih 'all', tampilkan semua kartu
            if (status === 'all') {
                card.style.display = 'block';
                filterInfo.classList.add('hidden');
            } else {
                // Tampilkan bar informasi filter
                filterInfo.classList.remove('hidden');
                statusText.innerText = (status === 'repairing' ? 'Proses/Dikerjakan' : status);
                
                // Cek status kartu
                if (card.getAttribute('data-status') === status) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            }
        });
    }
</script>