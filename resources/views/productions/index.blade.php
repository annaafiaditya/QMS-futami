@extends('layouts.app')

@section('title','Productions')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-semibold">Productions</h1>
    <form method="GET" class="flex items-center space-x-2">
        <input name="q" value="{{ $query ?? '' }}" placeholder="Search productions..." class="border rounded px-3 py-2 focus-ring transition-smooth" />
        <button class="btn-outline">Search</button>
    </form>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
@foreach($productions as $p)
    <article class="bg-white p-4 rounded-lg shadow-sm hover:shadow-md transition-smooth card-tilt">
        <a href="{{ route('productions.show', $p) }}" class="text-lg font-medium text-gray-900 hover:text-blue-600 transition-smooth">{{ $p->name }}</a>
        <p class="mt-2 text-sm text-gray-600">{{ 
            Str::limit($p->description, 140)
        }}</p>

        <div class="mt-3 flex items-center justify-between">
            <div class="text-xs text-gray-500">Departments: {{ $p->departments_count ?? $p->departments->count() }}</div>
            @if(auth()->user() && auth()->user()->isAdmin())
                <div class="space-x-3">
                    <button type="button" data-modal-open="editProductionModal" data-modal-action="{{ route('productions.update', $p) }}" data-modal-data='@json(["name" => $p->name, "description" => $p->description])' class="text-sm text-[var(--theme-dark)] hover:underline">Edit</button>
                    <form action="{{ route('productions.destroy', $p) }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button class="text-sm text-red-600 hover:underline" onclick="return confirm('Delete production?')">Delete</button>
                    </form>
                </div>
            @endif
        </div>
    </article>
@endforeach
</div>

<div class="mt-6">
    {{ $productions->links() }}
</div>

@if(auth()->user() && auth()->user()->isAdmin())
    <div class="mt-6">
        <button type="button" data-modal-open="createProductionModal" class="btn-primary inline-flex items-center gap-2">+
            Create Production
        </button>
    </div>

    {{-- Modal for create production --}}
    <x-modal id="createProductionModal" title="Create Production">
        <form method="POST" action="{{ route('productions.store') }}">
            @csrf
            <div class="space-y-3">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Name</label>
                    <input name="name" required class="mt-1 block w-full border rounded px-3 py-2 focus-ring" />
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Description</label>
                    <textarea name="description" rows="4" class="mt-1 block w-full border rounded px-3 py-2 focus-ring"></textarea>
                </div>
            </div>
            <div class="mt-4 text-right">
                <button type="button" data-modal-close class="btn-outline mr-2">Cancel</button>
                <button type="submit" class="btn-primary">Create</button>
            </div>
        </form>
    </x-modal>
    {{-- Edit production modal (reused for all productions) --}}
    <x-modal id="editProductionModal" title="Edit Production">
        <form method="POST" action="" id="editProductionForm">
            @csrf
            @method('PUT')
            <div class="space-y-3">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Name</label>
                    <input name="name" required class="mt-1 block w-full border rounded px-3 py-2 focus-ring" />
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Description</label>
                    <textarea name="description" rows="4" class="mt-1 block w-full border rounded px-3 py-2 focus-ring"></textarea>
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
