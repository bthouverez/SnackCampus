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
        Select day
        <select wire:model="day">
            @foreach($all_orders->map->date->unique() as $hday)
                <?php $strDate = new DateTime($hday); $strDate = $strDate->format('l, M jS'); ?>
                <option value="{{ $hday }}">{{ $hday == date('Y-m-d') ? 'Today' : $strDate }}</option>
            @endforeach
        </select>
    </div>
    <h2 class="text-2xl font-bold  px-3 py-2.5">Lunches count</h2>
    <div class="flex align-content-center mb-3">
    <?php $counters =  $orders->map->lunch->map->label->countBy() ?>
    @foreach($available_lunches->map->label as $lunch)
        <p class="border-4 rounded w-full mx-4 text-center">
            <span>{{ $lunch }}</span> <br>
            <span class="font-bold text-xl">{{ in_array($lunch, $counters->keys()->toArray()) ? $counters[$lunch] : 0 }}</span>
        </p>
    @endforeach
    </div>

    <h2 class="text-2xl font-bold  px-3 py-2.5">Orders</h2>
    <table class="w-full">
        <thead>
        <tr>
            <th class="border">Time</th>
            <th class="border">User</th>
            <th class="border">Lunch</th>
            <th class="border">Entree</th>
            <th class="border">Yoghurt</th>
            <th class="border">Dessert</th>
            <th class="border">Drink</th>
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
        </tbody>
    </table>
</div>
