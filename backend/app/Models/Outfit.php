<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Outfit extends Model
{
        protected $fillable = [
        'user_id',
        'name',
    ];

    public function clothes()
    {
        return $this->belongsToMany(Clothing::class, 'clothing_outfit');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
