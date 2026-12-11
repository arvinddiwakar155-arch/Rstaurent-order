@extends('layouts.app')
@section('title', 'Tables & QR')
@section('wrapclass', 'wide')
@section('nav')@include('admin._nav')@endsection

@section('content')
<div class="card">
    <h3>Naya table / seat</h3>
    <form method="POST" action="{{ route('admin.tables.store') }}" style="display:flex;gap:8px">
        @csrf
        <input type="text" name="number" placeholder="Table / Seat number (jaise 6 ya A1)" required>
        <button class="btn" type="submit">Add</button>
    </form>
</div>

<div class="grid">
@foreach($tables as $t)
    <div class="card" style="text-align:center">
        <h3>Table {{ $t->number }}</h3>
        {{-- QR image ek free online service se banti hai (internet chahiye). Offline chahiye to README dekhein --}}
        <img alt="QR" width="180" height="180"
             src="https://api.qrserver.com/v1/create-qr-code/?size=300x300&data={{ urlencode($t->customerUrl()) }}">
        <p class="muted" style="word-break:break-all"><a href="{{ $t->customerUrl() }}" target="_blank">{{ $t->customerUrl() }}</a></p>
        <button class="btn gray small" onclick="window.print()" type="button">Print</button>
        <form method="POST" action="{{ route('admin.tables.destroy', $t) }}" style="display:inline" onsubmit="return confirm('Delete karein?')">
            @csrf @method('DELETE')
            <button class="btn gray small" type="submit">Delete</button>
        </form>
    </div>
@endforeach
</div>
@endsection
