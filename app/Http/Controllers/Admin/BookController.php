<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Book;
use App\Models\Category;
use Illuminate\Support\Str;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->q;
        $books = Book::with('category')
            ->when($q, fn($qz) => $qz->where('title','like',"%{$q}%"))
            ->paginate(12);
        return view('admin.books.index', compact('books','q'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.books.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'=>'required|string',
            'author'=>'nullable|string',
            'description'=>'nullable|string',
            'category_id'=>'nullable|exists:categories,id',
            'stock'=>'required|integer|min:0',
            'cover'=>'nullable|image|max:2048'
        ]);

        $data['slug'] = Str::slug($data['title']).'-'.time();

        if($request->hasFile('cover')){
            $data['cover'] = $request->file('cover')->store('covers','public');
        }
        $data['stock_available'] = $data['stock'];
        Book::create($data);
        return redirect()->route('admin.books.index')->with('success','Buku ditambahkan');
    }

    public function edit(Book $book)
    {
        $categories = Category::all();
        return view('admin.books.edit', compact('book','categories'));
    }

    public function update(Request $request, Book $book)
    {
        $data = $request->validate([
            'title'=>'required|string',
            'author'=>'nullable|string',
            'description'=>'nullable|string',
            'category_id'=>'nullable|exists:categories,id',
            'stock'=>'required|integer|min:0',
            'cover'=>'nullable|image|max:2048'
        ]);
        if($request->hasFile('cover')){
            $data['cover'] = $request->file('cover')->store('covers','public');
        }
        // adjust stock_available if stock changed (simple logic)
        if(isset($data['stock'])){
            $diff = $data['stock'] - $book->stock;
            $book->stock_available = max(0, $book->stock_available + $diff);
        }
        $book->update($data);
        return redirect()->route('admin.books.index')->with('success','Buku diupdate');
    }

    public function destroy(Book $book)
    {
        $book->delete();
        return back()->with('success','Buku dihapus');
    }
}
