<?php

namespace App\Http\Livewire\Admin;

use App\Models\Consumable;
use App\Models\Order;
use Livewire\Component;

class DayOrders extends Component
{
    public $orders;
    public $all_orders;
    public $day;
    public $available_lunches;
    public $new_lunch;

    public function mount() {
        $this->all_orders = Order::all()->sortByDesc('date');
        $this->day = date('Y-m-d');
        $this->updatedDay();
    }

    public function updatedDay() {
        $this->orders = $this->all_orders->where('date', $this->day)->sortBy('time');
        $this->available_lunches =  Consumable::where('date', $this->day)->get();
        $this->new_lunch = '';
    }

    public function addLunch() {
        $l = new Consumable();
        $l->type_id = 1;
        $l->label = $this->new_lunch;
        $l->date = $this->day;
        $l->price = 4.0;
        $l->save();
        $this->updatedDay();
    }

    public function refresh() {
        $this->all_orders = Order::all();
        $this->updatedDay();
    }

    public function render()
    {
        return view('livewire.admin.day-orders');
    }
}
