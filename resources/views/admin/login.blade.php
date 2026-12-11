@extends('layouts.app')
@section('title', 'Admin Login')

@section('content')
<div class="card" style="max-width:380px;margin:60px auto">
    <h2>Admin Login</h2>
    <form method="POST" action="{{ route('admin.login.post') }}">
        @csrf
        <p><input type="password" name="password" placeholder="Password" autofocus></p>
        <button class="btn" type="submit">Login</button>
    </form>
</div>
@endsection
