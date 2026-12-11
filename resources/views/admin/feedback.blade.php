@extends('layouts.app')
@section('title', 'Feedback')
@section('wrapclass', 'wide')
@section('nav')@include('admin._nav')@endsection

@section('content')
<div class="card">
    <h3>Customer Feedback</h3>
    @if($feedbacks->isEmpty())<p>Abhi koi feedback nahi aaya.</p>@endif
    <table>
        @foreach($feedbacks as $f)
            <tr>
                <td>Table {{ $f->table->number ?? '-' }}</td>
                <td>{{ str_repeat('★', $f->rating) }}{{ str_repeat('☆', 5 - $f->rating) }}</td>
                <td>{{ $f->comment }}</td>
                <td class="muted">{{ $f->created_at->format('d M, h:i A') }}</td>
            </tr>
        @endforeach
    </table>
</div>
@endsection
