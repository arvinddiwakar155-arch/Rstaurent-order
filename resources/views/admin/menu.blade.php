@extends('layouts.app')
@section('title', 'Menu')
@section('wrapclass', 'wide')
@section('nav')@include('admin._nav')@endsection

@section('content')
<div class="card">
    <h3>Naya item</h3>
    <form method="POST" action="{{ route('admin.menu.store') }}" style="display:grid;grid-template-columns:2fr 1fr 1fr auto;gap:8px">
        @csrf
        <input type="text" name="name" placeholder="Naam" required>
        <input type="text" name="category" placeholder="Category" required>
        <input type="number" step="0.01" name="price" placeholder="Price" required>
        <button class="btn" type="submit">Add</button>
    </form>
</div>

<div class="card">
    <h3>Menu (khatam hone par "Khatam" kar dein)</h3>
    <table>
        <tr><th>Naam</th><th>Category</th><th>Price</th><th>Status</th><th></th></tr>
        @foreach($items as $item)
            <tr>
                <td>{{ $item->name }}</td>
                <td>{{ $item->category }}</td>
                <td>{{ config('restaurant.currency') }}{{ number_format($item->price, 0) }}</td>
                <td>
                    <form method="POST" action="{{ route('admin.menu.toggle', $item) }}">
                        @csrf
                        <button class="btn small {{ $item->is_available ? 'green' : '' }}" type="submit">
                            {{ $item->is_available ? 'Available' : 'Khatam' }}
                        </button>
                    </form>
                </td>
                <td>
                    <form method="POST" action="{{ route('admin.menu.destroy', $item) }}" onsubmit="return confirm('Delete karein?')">
                        @csrf @method('DELETE')
                        <button class="btn gray small" type="submit">Delete</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </table>
</div>
@endsection
