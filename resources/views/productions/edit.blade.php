@extends('layouts.app')

@section('title','Edit Production')

@section('content')
<h1 class="text-2xl font-bold">Edit Production</h1>
<form action="{{ route('productions.update', $production) }}" method="POST" class="mt-4 bg-white p-4 shadow">
    @csrf
    @method('PUT')
    <div>
        <label class="block">Name</label>
        <input name="name" value="{{ $production->name }}" class="border p-2 w-full" required />
        @error('name') <div class="text-red-600 text-sm mt-1">{{ $message }}</div> @enderror
    </div>
    <div class="mt-2">
        <label class="block">Description</label>
        <textarea name="description" class="border p-2 w-full">{{ $production->description }}</textarea>
        @error('description') <div class="text-red-600 text-sm mt-1">{{ $message }}</div> @enderror
    </div>
    <div class="mt-4">
        <button class="btn-primary">Save</button>
    </div>
</form>
@endsection
