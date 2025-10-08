@extends('layouts.app')

@section('title','Profile')

@section('content')
<h1 class="text-2xl font-bold">Profile</h1>
<div class="bg-white p-4 shadow mt-4">
    <p>Name: {{ auth()->user()->name ?? 'Guest' }}</p>
    <p>Email: {{ auth()->user()->email ?? '-' }}</p>
    <p>Role: {{ auth()->user()->role ?? '-' }}</p>
</div>
@endsection
