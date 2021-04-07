<div class="p-4">
    <h1 class="text-3xl font-bold  px-3 py-2">
        Stock
    </h1>

    <table class="w-full">
        <thead>
        <tr>
            <th class="border p-1">Id</th>
            <th class="border p-1">Type</th>
            <th class="border p-1">Quantity</th>
            <th class="border p-1">Label</th>
            <th class="border p-1">Price</th>
            <th class="border p-1">Date availability</th>
        </tr>
        </thead>
        <tbody>
        @foreach($consumables as $c)
            <tr>
                <td class="border p-1">{{ $c->id }}</td>
                <td class="border p-1">{{ $c->type->label }}</td>
                <td class="border p-1">{{ $c->stock }}</td>
                <td class="border p-1">{{ $c->label }}</td>
                <td class="border p-1">{{ $c->price }}</td>
                <td class="border p-1">{{ $c->date}}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
