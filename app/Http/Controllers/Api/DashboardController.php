<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Loan;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    // =========================
    // ADMIN DASHBOARD DATA
    // =========================
    public function dashboard()
    {
        $user = auth()->user();

        if (!$user->hasRole('admin')) {
            return response()->json(['message' => 'Unauthorized - Admin only'], 403);
        }

        $productCount = Product::count();
        $categoryCount = Category::count();
        $loanApprovedCount = Loan::where('status', 'approved')->count();

        return response()->json([
            'product_count' => $productCount,
            'category_count' => $categoryCount,
            'approved_loan_count' => $loanApprovedCount
        ]);
    }

    // =========================
    // USER DASHBOARD - PINJAMAN SAYA
    // =========================
    public function userDashboard()
    {
        $user = auth()->user();

        if (!$user->hasRole('user')) {
            return response()->json(['message' => 'Unauthorized - User only'], 403);
        }

        $loans = $user->loans()->with('product')->get();

        return response()->json([
            'loans' => $loans
        ]);
    }
}
