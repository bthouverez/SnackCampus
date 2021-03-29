<div class="p-4">
    <div class="flex justify-between">
        <h1 class="text-3xl font-bold  px-3 py-2">
            Registered orders
        </h1>
        <button  wire:click="refresh" type="button" class="focus:outline-none text-white text-sm py-2.5 px-5 rounded-md bg-blue-500 hover:bg-blue-600 hover:shadow-lg">
            Refresh
        </button>
    </div>
    <div class="text-center">
        Day <input type="date" wire:model="day" />
    </div>
    <h2 class="text-2xl font-bold  px-3 py-2.5">Lunches <input type="text" wire:model="new_lunch" wire:keydown.enter="addLunch" placeholder="Add lunch"></h2>
    <div class="flex sm:wrap align-content-center mb-3">
    <?php $counters =  $orders->map->lunch->map->label->countBy() ?>
    @foreach($available_lunches->map->label as $lunch)
        <p class="border-4 rounded w-full mx-4 text-center">
            <span>{{ $lunch }}</span> <br>
            <span class="font-bold text-xl">{{ in_array($lunch, $counters->keys()->toArray()) ? $counters[$lunch] : 0 }}</span>
        </p>
    @endforeach
        @if(!$available_lunches->count())
            <p class="border-4 rounded w-full mx-4 text-center">Registered lunches will appear here. Fill in <em>Add lunch</em> input and press Enter to add one.</p>
        @endif
    </div>


    <h2 class="text-2xl font-bold  px-3 py-2.5">Orders</h2>
    <table class="w-full">
        <thead>
        <tr>
            <th class="border p-3">Time</th>
            <th class="border p-3">User</th>
            <th class="border p-3">Lunch</th>
            <th class="border p-3">Entree</th>
            <th class="border p-3">Yoghurt</th>
            <th class="border p-3">Dessert</th>
            <th class="border p-3">Drink</th>
        </tr>
        </thead>
        <tbody>
        @foreach($orders as $order)
        <tr>
            <td class="border p-3">{{ substr($order->time, 0, 5 ) }}</td>
            <td class="border p-3">{{ $order->user->id }}</td>
            <td class="border p-3">{{ $order->lunch->label }}</td>
            <td class="border p-3">{{ $order->entree->label }}</td>
            <td class="border p-3">{{ $order->yoghurt->label }}</td>
            <td class="border p-3">{{ $order->dessert->label }}</td>
            <td class="border p-3">{{ $order->drink->label }}</td>
        </tr>
        @endforeach
        @if(!$orders->count())
            <tr>
                <td colspan="7" class="text-center border p-3">Users orders will appear here</td>
            </tr>
        @endif
        </tbody>
    </table>
</div>
