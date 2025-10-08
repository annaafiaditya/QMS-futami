@extends('layouts.app')

@section('title','Create SOP')

@section('content')
<h1 class="text-2xl font-bold">Create SOP for {{ $department->name }}</h1>
<form action="{{ route('departments.sops.store', $department) }}" method="POST" class="mt-4 bg-[var(--theme-pale)] p-4 shadow rounded">
    @csrf
    <div>
        <label class="block">Title</label>
        <input name="title" class="border p-2 w-full" required />
        @error('title') <div class="text-red-600 text-sm mt-1">{{ $message }}</div> @enderror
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
