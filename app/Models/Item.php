<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Item extends Model
{
    protected $fillable = [
        'title', 'category', 'price', 'description', 'experience',
        'image', 'firstname', 'lastname', 'user_id',
    ];

    // العلاقة مع User
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
