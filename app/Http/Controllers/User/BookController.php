<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Book;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->q;
        $category = $request->category;
        $books = Book::with('category')
            ->when($q, fn($qz)=> $qz->where('title','like',"%{$q}%")->orWhere('author','like',"%{$q}%"))
            ->when($category, fn($qz)=> $qz->where('category_id',$category))
            ->paginate(12);
        return view('user.books.index', compact('books','q','category'));
    }

    public function show(Book $book)
    {
        $book->load('reviews');
        return view('user.books.show', compact('book'));
    }
}
