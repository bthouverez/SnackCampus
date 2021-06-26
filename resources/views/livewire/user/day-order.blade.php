@php
    $ORDER_TIME_LIMIT = '10:30:00';
    $choices = $day_order ? $day_order->consumables()->map->id->toArray() : [];
    $dateTime = new DateTime;
    $is_available = $dateTime->diff(new DateTime('13:00:00'))->format('%R') == '+'; // Service available from 12:00 am to 1:00 pm
    $is_editable = $dateTime->diff(new DateTime($ORDER_TIME_LIMIT))->format('%R') == '+'; // Order editable from 12:00 am to ORDER_TIME_LIMIT
    //
    // dev options
    $is_available = $dateTime->diff(new DateTime('23:50:00'))->format('%R') == '+'; // Service available from 12:00 am to 1:00 pm
    $is_editable = $dateTime->diff(new DateTime('23:50:00'))->format('%R') == '+'; // Order editable from 12:00 am to ORDER_TIME_LIMIT

@endphp

<div class="p-4">
    @if($is_available)
        <div class="flex justify-between {{--align-items-center--}}">
            <h1 class="text-3xl font-bold  px-3 py-2">
                {{ $day_order ? 'Check' : 'Create' }} your meal -
                {{ $is_editable ? 'editable until '.$ORDER_TIME_LIMIT : 'can not edit anymore' }}
            </h1>
            <button  wire:click="save" type="button" class="focus:outline-none text-white text-sm py-2.5 px-5 rounded-md bg-blue-500 hover:bg-blue-600 hover:shadow-lg">
                Save
            </button>
        </div>
        @for($ii = 1; $ii < 6; ++$ii)
            <h2 class="text-2xl font-bold  px-3 py-2.5">{{ ucfirst($types->where('id', $ii)->first()->label) }}</h2>
            <div class="flex flex-wrap mb-3">
                @foreach($consumables->where('type_id', $ii) as $c)
                    <input type="radio"
                           name="{{ $types->where('id', $ii)->first()->label }}"
                           id="consumable{{ $c->id }}"
                           value="{{ $c->id }}"
                            {{ in_array($c->id, $choices) ? 'checked' : '' }}
                            {{ $is_editable ? '' : 'disabled' }}
                    >
                    <label class="border-4 min-w-1/8 rounded mx-1 mb-2 p-3 text-center" for="consumable{{ $c->id }}">
                        {{ $c->label }}
                    </label>
                @endforeach
                @if(!$consumables->where('type_id', $ii)->count())
                    <p class="border-4 min-w-1/8 rounded mx-1 mb-2 p-3 text-center">No {{ $types->where('id', $ii)->first()->label }} registered for this day</p>
                @endif
            </div>
        @endfor
    @else
        <h1 class="text-3xl font-bold  px-3 py-2">
            Service unavailable
        </h1>
        <p>Come back tomorrow before {{ $ORDER_TIME_LIMIT }} to register your order</p>
    @endif

</div>
