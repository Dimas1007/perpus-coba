<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Loan;
use App\Models\Book;
use Carbon\Carbon;

class LoanController extends Controller
{
    public function index()
    {
        $loans = Loan::with(['user','book'])->orderBy('created_at','desc')->paginate(20);
        return view('admin.loans.index', compact('loans'));
    }

    public function approve(Loan $loan)
    {
        if($loan->status !== 'pending'){
            return back()->with('error','Sudah diproses');
        }
        $book = $loan->book;
        if($book->stock_available <= 0){
            return back()->with('error','Stok tidak cukup');
        }
        $loan->status = 'borrowed';
        $loan->borrowed_at = Carbon::today();
        $loan->due_at = Carbon::today()->addDays(7); // default 7 hari
        $loan->save();

        $book->stock_available -= 1;
        $book->save();

        return back()->with('success','Peminjaman disetujui');
    }

    public function markReturned(Loan $loan)
    {
        if($loan->status !== 'borrowed' && $loan->status !== 'late'){
            return back()->with('error','Status tidak valid');
        }

        $loan->returned_at = Carbon::today();

        // hitung keterlambatan
        $due = $loan->due_at;
        $lateDays = max(0, Carbon::today()->diffInDays($due, false));
        $lateDays = Carbon::today()->greaterThan($due) ? Carbon::today()->diffInDays($due) : 0;
        $loan->days_late = $lateDays;
        $finePerDay = 10000; // Rp 10.000 per hari
        $loan->fine_amount = $lateDays * $finePerDay;
        $loan->status = 'returned';
        $loan->save();

        $book = $loan->book;
        $book->stock_available += 1;
        $book->save();

        return back()->with('success','Buku ditandai kembali');
    }

    // Optionally handle perpanjangan
    public function extend(Loan $loan)
    {
        if($loan->is_extended) return back()->with('error','Sudah pernah diperpanjang');
        if($loan->status !== 'borrowed') return back()->with('error','Tidak bisa diperpanjang');
        $loan->due_at = $loan->due_at->addDays(3); // tambah 3 hari
        $loan->is_extended = true;
        $loan->save();
        return back()->with('success','Perpanjangan berhasil 3 hari');
    }
}
