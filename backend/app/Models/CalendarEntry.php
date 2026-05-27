<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CalendarEntry extends Model
{
    protected $fillable = [
        'user_id',
        'date',
        'comment',
    ];
    public function clothes()
    {
        return $this->belongsToMany(Clothing::class, 'calendar_entry_clothing');
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
