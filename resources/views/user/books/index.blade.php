@extends('layouts.main')
@section('title','Daftar Buku')
@section('content')
<div class="flex items-center justify-between mb-4">
  <form method="GET" class="w-full">
    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari buku, penulis..." class="w-full border rounded p-2" />
  </form>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-4">
  @foreach($books as $book)
  <div class="bg-white rounded shadow p-4">
    <img src="{{ $book->cover ? asset('storage/'.$book->cover) : 'https://via.placeholder.com/200x260' }}" class="w-full h-48 object-cover mb-3 rounded">
    <h3 class="font-semibold text-lg">{{ Str::limit($book->title,40) }}</h3>
    <p class="text-sm text-gray-500">{{ $book->author }}</p>
    <p class="mt-2">
      <span class="inline-block px-2 py-1 bg-gray-100 rounded text-xs">{{ $book->category?->name }}</span>
      @if($book->stock_available <= 0)
        <span class="inline-block px-2 py-1 bg-red-100 text-red-700 text-xs">Dipinjam</span>
      @else
        <span class="inline-block px-2 py-1 bg-green-100 text-green-700 text-xs">Tersedia</span>
      @endif
    </p>
    <div class="mt-3 flex gap-2">
      <a href="{{ route('books.show',$book->slug) }}" class="inline-block px-3 py-2 border rounded">Detail</a>
      @auth
      <form method="POST" action="{{ route('books.borrow',$book) }}">
        @csrf
        <button class="px-3 py-2 bg-blue-600 text-white rounded">Pinjam</button>
      </form>
      <form method="POST" action="{{ route('books.wishlist',$book) }}">
        @csrf
        <button class="px-3 py-2 border rounded">❤</button>
      </form>
      @endauth
    </div>
  </div>
  @endforeach
</div>

<div class="mt-6">
  {{ $books->withQueryString()->links() }}
</div>
@endsection
