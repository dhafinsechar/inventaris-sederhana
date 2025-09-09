<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Loan;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        if (!Auth::check()) {
            return redirect('/login')->with('error-unauthorized', 'Login dulu');
        }

        $productCount = Product::count();
        $categoryCount = Category::count();
        $barangpinjaman = Loan::where('status', '=', 'approved')->count();
        return view('pages.dashboard.admin', compact('productCount', 'categoryCount', 'barangpinjaman'));
    }

    public function userDashboard()
    {
        $loans = Auth::user()->loans()->with('product')->get();
        return view('pages.loans.user.index', compact('loans'));
    }
}
