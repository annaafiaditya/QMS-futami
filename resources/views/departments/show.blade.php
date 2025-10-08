@extends('layouts.app')

@section('title',$department->name)

@section('content')
<h1 class="text-2xl font-bold">{{ $department->name }}</h1>
<p class="text-gray-600">{{ $department->description }}</p>

<div class="flex items-center justify-between mt-6">
    <h2 class="font-semibold">SOPs</h2>
    <form class="flex items-center" method="GET">
        <input name="sq" value="{{ $sq ?? '' }}" placeholder="Search SOPs..." class="border rounded px-2 py-1" />
        <button class="btn-outline ml-2">Search</button>
    </form>
</div>

@foreach($sops as $sop)
    <div class="bg-[var(--theme-pale)] p-3 shadow mt-2 rounded">
        <a href="{{ route('sops.show', $sop) }}" class="text-[var(--theme-dark)] font-medium">{{ $sop->title }}</a>
        @if(auth()->user() && auth()->user()->isAdmin())
            <div class="mt-2 space-x-2">
                <button type="button" data-modal-open="editSopModal" data-modal-action="{{ route('departments.sops.update', [$department, $sop]) }}" data-modal-data='@json(["title" => $sop->title, "description" => $sop->description])' class="text-sm text-[var(--theme-dark)]">Edit</button>
                <form action="{{ route('sops.destroy', $sop) }}" method="POST" class="inline">
                    @csrf
                    @method('DELETE')
                    <button class="text-sm text-red-600" onclick="return confirm('Delete SOP?')">Delete</button>
                </form>
            </div>
        @endif
    </div>
@endforeach

<div class="mt-4">
    {{ $sops->links() }}
</div>

@if(auth()->user() && auth()->user()->isAdmin())
    <div class="mt-4">
        <button type="button" data-modal-open="createSopModal" class="btn-primary px-4 py-2">Create SOP</button>
    </div>
    <x-modal id="createSopModal" title="Create SOP">
        <form method="POST" action="{{ route('departments.sops.store', $department) }}">
            @csrf
            <div class="space-y-3">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Title</label>
                    <input name="title" required class="mt-1 block w-full border rounded px-3 py-2 focus-ring" />
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Description</label>
                    <textarea name="description" rows="3" class="mt-1 block w-full border rounded px-3 py-2 focus-ring"></textarea>
                </div>
            </div>
            <div class="mt-4 text-right">
                <button type="button" data-modal-close class="btn-outline mr-2">Cancel</button>
                <button type="submit" class="btn-primary">Create</button>
            </div>
        </form>
    </x-modal>
    {{-- Edit SOP modal --}}
    <x-modal id="editSopModal" title="Edit SOP">
        <form method="POST" action="" id="editSopForm">
            @csrf
            @method('PUT')
            <div class="space-y-3">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Title</label>
                    <input name="title" required class="mt-1 block w-full border rounded px-3 py-2 focus-ring" />
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Description</label>
                    <textarea name="description" rows="3" class="mt-1 block w-full border rounded px-3 py-2 focus-ring"></textarea>
                </div>
            </div>
            <div class="mt-4 text-right">
                <button type="button" data-modal-close class="btn-outline mr-2">Cancel</button>
                <button type="submit" class="btn-primary">Save</button>
            </div>
        </form>
    </x-modal>
@endif

@endsection
