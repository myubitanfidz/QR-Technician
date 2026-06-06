<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Unit;
use App\Models\Category;
use App\Models\Location;
use App\Models\Ticket;



class UnitController extends Controller
{
    // app/Http/Controllers/UnitController.php

    // app/Http/Controllers/UnitController.php

    public function index(Request $request)
    {
        $categories = Category::all();
        $locations = Location::all();
        $selectedCategory = $request->query('category');
    
        $unitQuery = Unit::with(['category', 'location']);
        if ($selectedCategory) {
            $unitQuery->where('category_id', $selectedCategory);
        }
    
        $units = $unitQuery->get();
        $tickets = \App\Models\Ticket::with('unit.location')->orderBy('created_at', 'desc')->get();
    
        return view('technician.dashboard', compact('units', 'categories', 'locations', 'tickets', 'selectedCategory'));
    }

    public function create()
    {
        $categories = Category::all();
        $locations = Location::all();
        return view('units.create', compact('categories', 'locations'));
    }
    
    public function store(Request $request)
    {
        // Validasi dasar
        $request->validate([
            'name' => 'required',
            'category_id' => 'required',
            'location_id' => 'required',
        ]);

        // Mengambil data spek dinamis dari form
        // Kita simpan dalam bentuk Key => Value
        $technicalData = [];
        if($request->has('spec_labels')) {
            foreach($request->spec_labels as $index => $label) {
                if(!empty($label)) {
                    $technicalData[$label] = $request->spec_values[$index];
                }
            }
        }

        $unit = Unit::create([
            'uuid' => (string) \Illuminate\Support\Str::uuid(),
            'name' => $request->name,
            'category_id' => $request->category_id,
            'location_id' => $request->location_id,
            'technical_data' => $technicalData, // Laravel otomatis mengubah array ke JSON
            'status' => 'normal',
        ]);

        return redirect()->route('units.show', $unit->uuid);
    }

    public function show($uuid)
    {
        // Cari mesin berdasarkan UUID agar link aman
        $unit = Unit::with(['category', 'location'])->where('uuid', $uuid)->firstOrFail();
        
        return view('units.show', compact('unit'));
    }

    public function storeCategory(Request $request)
    {
        $request->validate(['name' => 'required|unique:categories,name']);
        Category::create(['name' => $request->name]);
        return redirect()->back()->with('success', 'Kategori berhasil ditambahkan');
    }

    public function storeLocation(Request $request)
    {
        $request->validate(['name' => 'required|unique:locations,name']);
        Location::create(['name' => $request->name]);
        return redirect()->back()->with('success', 'Lokasi berhasil ditambahkan');
    }
}
