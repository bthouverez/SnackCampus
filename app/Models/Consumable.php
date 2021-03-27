<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Consumable extends Model
{
    use HasFactory;

    public function type() {
        return $this->belongsTo(Type::class);
    }

    // TODO Broken
    public function orders() {
        return $this->belongsToMany(Order::class);
    }
}
