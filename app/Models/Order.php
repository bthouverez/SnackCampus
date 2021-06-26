<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    public function user() {
        return $this->belongsTo(User::class);
    }

    // TODO broken
    public function consumables() {
//        return $this->hasMany(Consumable::class);
        return collect([$this->lunch, $this->entree, $this->yoghurt, $this->dessert, $this->drink]);
    }
    public function entree() {
        return $this->hasOne(Consumable::class, 'id','entree_id');
    }
    public function lunch() {
        return $this->hasOne(Consumable::class, 'id','lunch_id');
    }
    public function yoghurt() {
        return $this->hasOne(Consumable::class, 'id','yoghurt_id');
    }
    public function dessert() {
        return $this->hasOne(Consumable::class, 'id','dessert_id');
    }
    public function drink() {
        return $this->hasOne(Consumable::class, 'id','drink_id');
    }

}
