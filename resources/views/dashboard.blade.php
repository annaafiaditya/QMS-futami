<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    {{ __("You're logged in!") }}
                    <div class="mt-4 grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div class="p-4 bg-[var(--theme-pale)] rounded">
                            <div class="text-sm text-[var(--theme-dark)]">Productions</div>
                            <div class="text-2xl font-bold">{{ \App\Models\Production::count() }}</div>
                        </div>
                        <div class="p-4 bg-[var(--theme-pale)] rounded">
                            <div class="text-sm text-[var(--theme-dark)]">Departments</div>
                            <div class="text-2xl font-bold">{{ \App\Models\Department::count() }}</div>
                        </div>
                        <div class="p-4 bg-[var(--theme-pale)] rounded">
                            <div class="text-sm text-[var(--theme-dark)]">SOPs</div>
                            <div class="text-2xl font-bold">{{ \App\Models\Sop::count() }}</div>
                        </div>
                    </div>

                    @if(auth()->user() && auth()->user()->isAdmin())
                        <div class="mt-6 space-x-2">
                            <button type="button" data-modal-open="createProductionModal" class="btn-primary px-3 py-2">New Production</button>
                            <a href="{{ route('productions.index') }}" class="btn-outline px-3 py-2">Manage Productions</a>
                        </div>
                        {{-- include modal for create production on dashboard page as well --}}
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
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
