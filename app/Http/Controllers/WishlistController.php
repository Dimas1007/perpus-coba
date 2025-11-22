<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Wishlist;
use App\Models\Book;

class WishlistController extends Controller
{
    public function toggle(Request $request, Book $book)
    {
        $user = $request->user();
        $exist = Wishlist::where('user_id',$user->id)->where('book_id',$book->id)->first();
        if($exist){
            $exist->delete();
            return back()->with('success','Dihapus dari favorit');
        }
        Wishlist::create(['user_id'=>$user->id,'book_id'=>$book->id]);
        return back()->with('success','Ditambahkan ke favorit');
    }

    public function index(Request $request)
    {
        $items = $request->user()->wishlists()->with('book')->get();
        return view('user.wishlist.index', compact('items'));
    }
}
