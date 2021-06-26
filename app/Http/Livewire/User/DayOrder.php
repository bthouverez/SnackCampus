<?php

namespace App\Http\Livewire\User;

use App\Models\Consumable;
use App\Models\Order;
use App\Models\Type;
use Livewire\Component;

class DayOrder extends Component
{
    public $consumables;
    public $orders_history;
    public $day_order;
    public $types;

    // TODO save()
    // not after 10h30

    public function mount() {
        $consumables = Consumable::where('type_id', '!=', 1)->get();
        $this->consumables = Consumable::where('date', date('Y-m-d'))->where('type_id', 1)->get()->concat($consumables);
        $this->types = Type::all();
        $this->orders_history = Order::where('user_id', auth()->user()->id)->orderByDesc('date')->get();

        if($this->orders_history->count() && $this->orders_history->first()->date == date('Y-m-d'))
            $this->day_order = $this->orders_history->shift();
        else
            $this->day_order = null;
    }

    public function save() {

    }

    public function render()
    {
        return view('livewire.user.day-order');
    }
}
