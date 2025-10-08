@extends('layouts.app')

@section('title',$sop->title)

@section('content')
<h1 class="text-2xl font-bold">{{ $sop->title }}</h1>
<p class="text-gray-600">{{ $sop->description }}</p>

<div class="flex items-center justify-between mt-6">
    <h2 class="font-semibold">Items</h2>
    <form class="flex items-center" method="GET">
        <input name="iq" value="{{ $iq ?? '' }}" placeholder="Search items..." class="border rounded px-2 py-1" />
        <button class="btn-outline ml-2">Search</button>
    </form>
</div>

@foreach($items as $item)
    <div class="bg-[var(--theme-pale)] p-3 shadow mt-2 rounded">
        <a href="{{ route('sop_items.show', $item) }}" class="text-[var(--theme-dark)] font-medium">{{ $item->title }}</a>
        @if(auth()->user() && auth()->user()->isAdmin())
            <div class="mt-2 space-x-2">
                <button type="button" data-modal-open="editItemModal" data-modal-action="{{ route('sops.items.update', [$sop, $item]) }}" data-modal-data='@json(["title" => $item->title, "content" => $item->content])' class="text-sm text-[var(--theme-dark)]">Edit</button>
                <form action="{{ route('sop_items.destroy', $item) }}" method="POST" class="inline">
                    @csrf
                    @method('DELETE')
                    <button class="text-sm text-red-600" onclick="return confirm('Delete item?')">Delete</button>
                </form>
            </div>
        @endif
    </div>
@endforeach

<div class="mt-4">
    {{ $items->links() }}
</div>

@if(auth()->user() && auth()->user()->isAdmin())
    <div class="mt-4">
    <a href="{{ route('sops.items.create', $sop) }}" class="btn-primary px-4 py-2">Create Item</a>
    </div>
@endif

    {{-- Edit Item modal for items on this SOP --}}
    <x-modal id="editItemModal" title="Edit Item">
        <form method="POST" action="" id="editItemForm">
            @csrf
            @method('PUT')
            <div class="space-y-3">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Title</label>
                    <input name="title" required class="mt-1 block w-full border rounded px-3 py-2 focus-ring" />
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Content</label>
                    <textarea name="content" rows="4" class="mt-1 block w-full border rounded px-3 py-2 focus-ring"></textarea>
                </div>
            </div>
            <div class="mt-4 text-right">
                <button type="button" data-modal-close class="btn-outline mr-2">Cancel</button>
                <button type="submit" class="btn-primary">Save</button>
            </div>
        </form>
    </x-modal>

@endsection
