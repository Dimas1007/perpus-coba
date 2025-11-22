@extends('layouts.main')
@section('title', $book->title)
@section('content')
<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
  <div>
    <img src="{{ $book->cover ? asset('storage/'.$book->cover) : 'https://via.placeholder.com/300x400' }}" class="rounded shadow">
  </div>
  <div class="md:col-span-2">
    <h1 class="text-2xl font-bold">{{ $book->title }}</h1>
    <p class="text-sm text-gray-500">{{ $book->author }} - {{ $book->category?->name }}</p>
    <p class="mt-4">{{ $book->description }}</p>

    <div class="mt-6 flex gap-3">
      @auth
        <form method="POST" action="{{ route('books.borrow',$book) }}">@csrf<button class="px-4 py-2 bg-blue-600 text-white rounded">Pinjam</button></form>
        <form method="POST" action="{{ route('books.wishlist',$book) }}">@csrf<button class="px-4 py-2 border rounded">Favorit</button></form>
      @else
        <a href="{{ route('login') }}" class="px-4 py-2 bg-blue-600 text-white rounded">Login untuk Pinjam</a>
      @endauth
    </div>

    <hr class="my-6">

    <h3 class="font-semibold">Ulasan</h3>
    @foreach($book->reviews as $rev)
      <div class="border p-3 rounded mt-3">
        <div class="text-sm text-gray-600">{{ $rev->user->name }} - {{ $rev->created_at->format('d M Y') }}</div>
        <div class="mt-1">⭐ {{ $rev->rating }}</div>
        <div class="mt-2">{{ $rev->comment }}</div>
      </div>
    @endforeach
  </div>
</div>
@endsection
