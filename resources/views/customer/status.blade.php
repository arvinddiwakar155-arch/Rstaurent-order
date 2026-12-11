@extends('layouts.app')
@section('title', 'Mere Orders')

@push('head')
    @if($order && $order->status !== 'paid')<meta http-equiv="refresh" content="20">@endif
@endpush

@section('content')
<div class="card">
    <h2>Table / Seat No: {{ $table->number }}</h2>
    <a href="{{ route('customer.menu', $table->token) }}">← Menu par wapas / Aur order karein</a>
</div>

@if(! $order || $order->items->isEmpty())
    <div class="card">Abhi tak koi order nahi hai. <a href="{{ route('customer.menu', $table->token) }}">Menu dekhein</a></div>
@else
    <div class="card">
        <h3>Aapka Order
            @if($order->status === 'paid') <span class="badge green">Paid</span>
            @elseif($order->status === 'payment_requested') <span class="badge orange">Payment request bheji gayi</span>
            @endif
        </h3>
        @foreach($order->items as $item)
            <div class="row">
                <div>{{ $item->name }} × {{ $item->quantity }}</div>
                <div>
                    @php
                        $labels = ['pending'=>['Mil gaya, shuru hoga','orange'],'preparing'=>['Ban raha hai','orange'],'served'=>['Serve ho gaya','green'],'cancelled'=>['Cancel','red']];
                        [$txt,$cls] = $labels[$item->status] ?? [$item->status,''];
                    @endphp
                    <span class="badge {{ $cls }}">{{ $txt }}</span>
                    {{ config('restaurant.currency') }}{{ number_format($item->price * $item->quantity, 0) }}
                </div>
            </div>
        @endforeach
        <div class="row"><strong>Total</strong><strong>{{ config('restaurant.currency') }}{{ number_format($order->total, 0) }}</strong></div>

        @if($order->status !== 'paid')
            <p><a class="btn green" href="{{ route('customer.pay', $table->token) }}">Bill / Payment karein</a></p>
        @endif
    </div>
@endif

<div class="card">
    <h3>Feedback dijiye</h3>
    <form method="POST" action="{{ route('customer.feedback', $table->token) }}">
        @csrf
        <div class="stars">
            @for($i = 1; $i <= 5; $i++)
                <label><input type="radio" name="rating" value="{{ $i }}" required> {{ $i }}★</label>
            @endfor
        </div>
        <p><textarea name="comment" rows="3" placeholder="Khana / service kaisa laga? (optional)"></textarea></p>
        <button class="btn" type="submit">Feedback bhejein</button>
    </form>
</div>
@endsection
