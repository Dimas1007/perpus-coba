<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Loan;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBooks = Book::count();
        $borrowed = Loan::whereIn('status',['borrowed','late'])->count();
        $users = User::count();
        $lateCount = Loan::where('days_late','>',0)->count();
        $popularBooks = Book::withCount('loans')->orderBy('loans_count','desc')->limit(5)->get();

        return view('admin.dashboard.index', compact('totalBooks','borrowed','users','lateCount','popularBooks'));
    }
}
