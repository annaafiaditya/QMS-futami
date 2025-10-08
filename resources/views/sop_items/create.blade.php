@extends('layouts.app')

@section('title','Create Item')

@section('content')
<h1 class="text-2xl font-bold">Create Item for {{ $sop->title }}</h1>
<form action="{{ route('sops.items.store', $sop) }}" method="POST" class="mt-4 bg-[var(--theme-pale)] p-4 shadow rounded">
    @csrf
    <div>
        <label class="block">Title</label>
        <input name="title" class="border p-2 w-full" required />
        @error('title') <div class="text-red-600 text-sm mt-1">{{ $message }}</div> @enderror
    </div>
    <div class="mt-2">
        <label class="block">Content</label>
        <textarea name="content" class="border p-2 w-full"></textarea>
        @error('content') <div class="text-red-600 text-sm mt-1">{{ $message }}</div> @enderror
    </div>
    <div class="mt-4">
        <button class="btn-primary">Create</button>
    </div>
</form>
@endsection
