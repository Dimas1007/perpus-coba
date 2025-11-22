<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Loan;
use App\Models\Book;
use Carbon\Carbon;

class LoanController extends Controller
{
    public function requestLoan(Request $request, Book $book)
    {
        $user = $request->user();

        // cek stok
        if($book->stock_available <= 0){
            // buat pemesanan (booking)
            $loan = Loan::create([
                'user_id' => $user->id,
                'book_id' => $book->id,
                'status' => 'pending',
            ]);
            return back()->with('info','Buku tidak tersedia, permintaan peminjaman tercatat (pending).');
        }

        // batasi peminjaman maksimal (misal 3)
        $activeCount = Loan::where('user_id',$user->id)->whereIn('status',['borrowed','approved','pending'])->count();
        if($activeCount >= 3){
            return back()->with('error','Maksimal 3 peminjaman aktif.');
        }

        $loan = Loan::create([
            'user_id'=>$user->id,
            'book_id'=>$book->id,
            'status'=>'borrowed',
            'borrowed_at'=>Carbon::today(),
            'due_at'=>Carbon::today()->addDays(7),
        ]);

        $book->stock_available -= 1;
        $book->save();

        return redirect()->route('user.loans.index')->with('success','Buku berhasil dipinjam');
    }

    public function index(Request $request)
    {
        $loans = $request->user()->loans()->with('book')->orderBy('created_at','desc')->get();
        return view('user.loans.index', compact('loans'));
    }

    public function return(Request $request, Loan $loan)
    {
        // user mengembalikan
        if($loan->user_id !== $request->user()->id) abort(403);
        if(!in_array($loan->status, ['borrowed','late'])) return back()->with('error','Status tidak valid');

        $loan->returned_at = Carbon::today();
        $loan->status = 'returned';
        $loan->days_late = Carbon::today()->greaterThan($loan->due_at) ? Carbon::today()->diffInDays($loan->due_at) : 0;
        $loan->fine_amount = $loan->days_late * 10000;
        $loan->save();

        $book = $loan->book;
        $book->stock_available += 1;
        $book->save();

        return back()->with('success','Terima kasih, buku berhasil dikembalikan');
    }
}
