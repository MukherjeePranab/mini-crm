@extends('layouts.crm')
@section('title', 'Add lead')

@section('content')
<h1 class="h3 mb-3">Add lead</h1>
<div class="card"><div class="card-body">
    <form method="POST" action="{{ route('leads.store') }}">
        @csrf
        @include('leads._form')
        <div class="mt-4 d-flex gap-2">
            <button class="btn btn-primary">Save lead</button>
            <a href="{{ route('leads.index') }}" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>
</div></div>
@endsection
