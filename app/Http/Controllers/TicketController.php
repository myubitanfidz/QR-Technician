<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ticket;
use App\Models\Unit;   

class TicketController extends Controller
{
    

    public function index()
    {
        
        $tickets = Ticket::with('unit.location')->orderBy('created_at', 'desc')->get();
        return view('technician.dashboard', compact('tickets'));
    }

    public function publicReport($uuid)
    {
        // Mengambil data mesin beserta kategori dan lokasi
        $unit = Unit::with(['category', 'location'])->where('uuid', $uuid)->firstOrFail();
        
        // Mengarahkan ke file resources/views/reports/public.blade.php
        return view('reports.public', compact('unit'));
    }

    public function storeReport(Request $request, $uuid)
    {
        $unit = Unit::where('uuid', $uuid)->firstOrFail();

        $request->validate([
            'reporter_name' => 'required|string|max:50',
            'description' => 'required|string|min:10',
            'photo' => 'image|mimes:jpeg,png,jpg|max:2048', // Maksimal 2MB
        ]);

        $path = null;
        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('reports', 'public');
        }

        Ticket::create([
            'unit_id' => $unit->id,
            'reporter_name' => $request->reporter_name,
            'description' => $request->description,
            'photo_path' => $path,
            'status' => 'pending',
        ]);

        // Ubah status mesin menjadi 'broken' secara otomatis
        $unit->update(['status' => 'broken']);

        return redirect()->back()->with('success', 'Laporan berhasil dikirim. Teknisi akan segera mengecek.');
    }

    public function updateStatus(Request $request, Ticket $ticket)
    {
        $request->validate(['status' => 'required']);
        
        $ticket->update([
            'status' => $request->status,
            'technician_note' => $request->note
        ]);
    
        // Jika status tiket 'resolved', kembalikan status mesin ke 'normal'
        if ($request->status == 'resolved') {
            $ticket->unit->update(['status' => 'normal']);
        }
    
        return redirect()->back()->with('success', 'Status laporan berhasil diperbarui.');
    }
}
