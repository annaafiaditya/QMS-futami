@extends('layouts.app')

@section('title',$item->title)

@section('content')
<h1 class="text-2xl font-bold">{{ $item->title }}</h1>
<p class="text-gray-600">{!! nl2br(e($item->content)) !!}</p>

<h3 class="mt-4 font-semibold">Visit Links</h3>
@foreach($item->visitLinks as $link)
    <div class="bg-[var(--theme-pale)] p-3 rounded shadow mt-2 flex flex-col sm:flex-row sm:items-center sm:justify-between">
        <a href="{{ route('visit_links.visit', $link) }}" target="_blank" class="text-[var(--theme-dark)] font-medium">{{ $link->url }}</a>
        <div class="text-sm text-[var(--theme-dark)] mt-2 sm:mt-0">Visited at: {{ $link->visited_at ?? 'Never' }}</div>
    </div>
@endforeach

@if(auth()->user() && auth()->user()->isAdmin())
    <form action="{{ route('sop_items.visit_links.store', $item) }}" method="POST" class="mt-3 bg-[var(--theme-pale)] p-3 shadow rounded">
        @csrf
        <label class="block">Add Visit Link</label>
        <input name="url" class="border p-2 w-full" placeholder="https://example.com" required />
    <div class="mt-2"><button class="btn-primary px-3 py-1">Add</button></div>
    </form>
@endif

<h3 class="mt-4 font-semibold">Notes</h3>
@foreach($item->notes as $note)
    <div class="bg-[var(--theme-pale)] p-3 rounded shadow mt-2">
        <div class="text-sm text-[var(--theme-dark)]">{{ $note->user->name ?? 'Unknown' }} at {{ $note->created_at }}</div>
        <div class="mt-1 text-[color:var(--theme-dark)]">{{ $note->content }}</div>
    </div>
@endforeach

@if(auth()->user() && auth()->user()->isAdmin())
    <form action="{{ route('sop_items.notes.store', $item) }}" method="POST" class="mt-3 bg-[var(--theme-pale)] p-3 shadow rounded">
        @csrf
        <label class="block">Add Note</label>
        <textarea name="content" class="border p-2 w-full" required></textarea>
    <div class="mt-2"><button class="btn-primary px-3 py-1">Add Note</button></div>
    </form>
@endif

@endsection
