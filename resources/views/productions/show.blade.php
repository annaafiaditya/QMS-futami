@extends('layouts.app')

@section('title',$production->name)

@section('content')
<h1 class="text-2xl font-bold">{{ $production->name }}</h1>
<p class="text-gray-600">{{ $production->description }}</p>

<div class="flex items-center justify-between mt-6">
    <h2 class="font-semibold">Departments</h2>
    <form class="flex items-center" method="GET">
        <input name="dq" value="{{ $dq ?? '' }}" placeholder="Search departments..." class="border rounded px-2 py-1" />
        <button class="btn-outline ml-2">Search</button>
    </form>
</div>

@foreach($departments as $d)
    <div class="bg-[var(--theme-pale)] p-3 shadow mt-2 rounded">
        <a href="{{ route('departments.show', $d) }}" class="text-[var(--theme-dark)] font-medium">{{ $d->name }}</a>
        @if(auth()->user() && auth()->user()->isAdmin())
            <div class="mt-2 space-x-2">
                <button type="button" data-modal-open="editDepartmentModal" data-modal-action="{{ route('departments.update', $d) }}" data-modal-data='@json(["name" => $d->name, "description" => $d->description])' class="text-sm text-[var(--theme-dark)]">Edit</button>
                <form action="{{ route('departments.destroy', $d) }}" method="POST" class="inline">
                    @csrf
                    @method('DELETE')
                    <button class="text-sm text-red-600" onclick="return confirm('Delete department?')">Delete</button>
                </form>
            </div>
        @endif
    </div>
@endforeach

<div class="mt-4">
    {{ $departments->links() }}
</div>

@if(auth()->user() && auth()->user()->isAdmin())
    <div class="mt-4">
        <button type="button" data-modal-open="createDepartmentModal" class="btn-primary px-4 py-2">Create Department</button>
    </div>
    <x-modal id="createDepartmentModal" title="Create Department">
        <form method="POST" action="{{ route('productions.departments.store', $production) }}">
            @csrf
            <div class="space-y-3">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Name</label>
                    <input name="name" required class="mt-1 block w-full border rounded px-3 py-2 focus-ring" />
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
    {{-- Edit Department modal --}}
    <x-modal id="editDepartmentModal" title="Edit Department">
        <form method="POST" action="" id="editDepartmentForm">
            @csrf
            @method('PUT')
            <div class="space-y-3">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Name</label>
                    <input name="name" required class="mt-1 block w-full border rounded px-3 py-2 focus-ring" />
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
