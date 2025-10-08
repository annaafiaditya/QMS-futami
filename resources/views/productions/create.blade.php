@extends('layouts.app')

@section('title','Create Production')

@section('content')
<h1 class="text-2xl font-bold">Create Production</h1>
<form action="{{ route('productions.store') }}" method="POST" class="mt-4 bg-white p-4 shadow">
    @csrf
    <div>
        <label class="block">Name</label>
        <input name="name" class="border p-2 w-full" required />
        @error('name') <div class="text-red-600 text-sm mt-1">{{ $message }}</div> @enderror
    </div>
    <div class="mt-2">
        <label class="block">Description</label>
        <textarea name="description" class="border p-2 w-full"></textarea>
        @error('description') <div class="text-red-600 text-sm mt-1">{{ $message }}</div> @enderror
    </div>
    <div class="mt-4">
        <button class="btn-primary">Create</button>
    </div>
</form>
@endsection
