<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Clothing extends Model
{
    protected $table = 'clothing';
    protected $fillable = [
        'user_id',
        'image',
        'category',
        'colors',
        'material',
        'brand',
        'season',
        'purchase_date',
    ];
    protected $casts = [
        'colors' => 'array',
        'purchase_date' => 'date',
    ];
    public function outfits()
    {
        return $this->belongsToMany(Outfit::class, 'clothing_outfit');
    }
    public function calendarEntries()
    {
        return $this->belongsToMany(CalendarEntry::class, 'calendar_entry_clothing');
    }
}
