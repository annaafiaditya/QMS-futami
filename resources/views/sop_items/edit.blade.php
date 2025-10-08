@extends('layouts.app')

@section('title','Edit Item')

@section('content')
<h1 class="text-2xl font-bold">Edit Item</h1>
<form action="{{ route('sop_items.update', $item) }}" method="POST" class="mt-4 bg-[var(--theme-pale)] p-4 shadow rounded">
    @csrf
    @method('PUT')
    <div>
        <label class="block">Title</label>
        <input name="title" value="{{ $item->title }}" class="border p-2 w-full" required />
        @error('title') <div class="text-red-600 text-sm mt-1">{{ $message }}</div> @enderror
    </div>
    <div class="mt-2">
        <label class="block">Content</label>
        <textarea name="content" class="border p-2 w-full">{{ $item->content }}</textarea>
        @error('content') <div class="text-red-600 text-sm mt-1">{{ $message }}</div> @enderror
    </div>
    <div class="mt-4">
        <button class="btn-primary">Save</button>
    </div>
</form>
@endsection
