<?php

namespace App\Http\Livewire\Admin;

use App\Models\Consumable;
use Livewire\Component;

class Stock extends Component
{

    /**
     * @var Consumable[]|\Illuminate\Database\Eloquent\Collection|mixed
     */
    public $consumables;

    public function mount() {
        $this->consumables = Consumable::all();
    }

    public function render()
    {
        return view('livewire.admin.stock');
    }
}
