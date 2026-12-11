@extends('layouts.app')
@section('title', 'Menu')

@section('content')
<div class="card">
    <h2>Table / Seat No: {{ $table->number }}</h2>
    <div class="muted">Apni seat se hi order kijiye, kisi ko bulane ki zarurat nahi.</div>
    @if($order && $order->items->count())
        <p><a href="{{ route('customer.status', $table->token) }}">Mere orders / Bill dekhein →</a></p>
    @endif
</div>

<form method="POST" action="{{ route('customer.order', $table->token) }}" id="orderForm">
    @csrf
    @foreach($items as $category => $list)
        <div class="card">
            <h3>{{ $category }}</h3>
            @foreach($list as $item)
                <div class="row">
                    <div>
                        <strong>{{ $item->name }}</strong><br>
                        <span class="muted">{{ config('restaurant.currency') }}{{ number_format($item->price, 0) }}</span>
                    </div>
                    @if($item->is_available)
                        <input type="number" class="qty" min="0" max="20"
                               name="qty[{{ $item->id }}]" value="{{ old('qty.'.$item->id, 0) }}"
                               data-price="{{ $item->price }}">
                    @else
                        <span class="badge red">Khatam ho gaya</span>
                    @endif
                </div>
            @endforeach
        </div>
    @endforeach

    <div class="bar">
        <div>Ye order: <strong id="total">{{ config('restaurant.currency') }}0</strong></div>
        <button class="btn" type="submit">Order bhejein</button>
    </div>
</form>

<script>
    const cur = @json(config('restaurant.currency'));
    function recalc() {
        let t = 0;
        document.querySelectorAll('input.qty').forEach(i => t += (parseInt(i.value) || 0) * parseFloat(i.dataset.price));
        document.getElementById('total').textContent = cur + t.toFixed(0);
    }
    document.querySelectorAll('input.qty').forEach(i => i.addEventListener('input', recalc));
    recalc();
</script>
@endsection
