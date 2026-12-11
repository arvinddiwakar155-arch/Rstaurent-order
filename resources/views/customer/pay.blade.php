@extends('layouts.app')
@section('title', 'Payment')

@section('content')
<div class="card">
    <h2>Bill - Table {{ $table->number }}</h2>
    @foreach($order->items->where('status', '!=', 'cancelled') as $item)
        <div class="row">
            <div>{{ $item->name }} × {{ $item->quantity }}</div>
            <div>{{ config('restaurant.currency') }}{{ number_format($item->price * $item->quantity, 0) }}</div>
        </div>
    @endforeach
    <div class="row"><strong>Kul Raashi</strong><strong>{{ config('restaurant.currency') }}{{ number_format($order->total, 0) }}</strong></div>
</div>

<div class="card">
    <h3>Payment kaise karenge?</h3>
    <form method="POST" action="{{ route('customer.pay.process', $table->token) }}">
        @csrf
        <p><label><input type="radio" name="method" value="online" required> Online (UPI / Card)</label></p>
        <p><label><input type="radio" name="method" value="cash"> Cash - staff table par aayega</label></p>
        <button class="btn green" type="submit">Payment karein</button>
        <a class="btn gray" href="{{ route('customer.status', $table->token) }}">Wapas</a>
    </form>
</div>
@endsection
