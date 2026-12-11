@extends('layouts.app')
@section('title', 'Live Orders')
@section('wrapclass', 'wide')
@push('head')<meta http-equiv="refresh" content="15">@endpush
@section('nav')@include('admin._nav')@endsection

@section('content')
<h2>Live Orders <span class="muted">(har 15 second me refresh)</span></h2>

@if($orders->isEmpty())
    <div class="card">Abhi koi active order nahi hai.</div>
@endif

<div class="grid">
@foreach($orders as $order)
    <div class="card">
        <h3>Table {{ $order->table->number }}
            @if($order->status === 'payment_requested')
                <span class="badge orange">Payment ({{ $order->payment_method }})</span>
            @endif
        </h3>
        @foreach($order->items as $item)
            <div class="row">
                <div>{{ $item->name }} × {{ $item->quantity }}<br><span class="badge">{{ $item->status }}</span></div>
                <form method="POST" action="{{ route('admin.items.status', $item) }}">
                    @csrf
                    <select name="status" onchange="this.form.submit()">
                        @foreach(['pending','preparing','served','cancelled'] as $s)
                            <option value="{{ $s }}" @selected($item->status === $s)>{{ $s }}</option>
                        @endforeach
                    </select>
                </form>
            </div>
        @endforeach
        <div class="row"><strong>Total</strong><strong>{{ config('restaurant.currency') }}{{ number_format($order->total, 0) }}</strong></div>
        <form method="POST" action="{{ route('admin.orders.paid', $order) }}">
            @csrf
            <button class="btn green small" type="submit">Paid mark karein</button>
        </form>
    </div>
@endforeach
</div>
@endsection
