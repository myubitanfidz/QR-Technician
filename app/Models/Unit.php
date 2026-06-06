<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Unit extends Model
{
    protected $fillable = [
        'uuid', 
        'name', 
        'category_id', 
        'location_id', 
        'technical_data', 
        'status'
    ];

    // Beritahu Laravel bahwa technical_data harus diperlakukan sebagai array/json
    protected $casts = [
        'technical_data' => 'array',
    ];

    public function category() {
        return $this->belongsTo(Category::class);
    }

    public function location() {
        return $this->belongsTo(Location::class);
    }
}