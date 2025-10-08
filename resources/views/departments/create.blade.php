@extends('layouts.app')

@section('title','Create Department')

@section('content')
<h1 class="text-2xl font-bold">Create Department for {{ $production->name }}</h1>
<form action="{{ route('productions.departments.store', $production) }}" method="POST" class="mt-4 bg-[var(--theme-pale)] p-4 shadow rounded">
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
