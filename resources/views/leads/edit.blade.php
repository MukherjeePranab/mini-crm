@extends('layouts.crm')
@section('title', 'Edit lead')

@section('content')
<h1 class="h3 mb-3">Edit lead: {{ $lead->name }}</h1>
<div class="card"><div class="card-body">
    <form method="POST" action="{{ route('leads.update', $lead) }}">
        @csrf @method('PUT')
        @include('leads._form')
        <div class="mt-4 d-flex gap-2">
            <button class="btn btn-primary">Save changes</button>
            <a href="{{ route('leads.show', $lead) }}" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>
</div></div>
@endsection
