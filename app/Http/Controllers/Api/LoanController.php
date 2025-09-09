<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Loan;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoanController extends Controller
{
    // =========================
    // INDEX USER / ADMIN
    // =========================
    public function index()
    {
        $user = auth()->user();

        if ($user->hasRole('admin')) {
            $loans = Loan::with('user', 'product')->latest()->get();
        } else {
            $loans = Loan::with('product')
                ->where('user_id', $user->id)
                ->latest()
                ->get();
        }

        return response()->json([
            'status' => 'success',
            'data' => $loans,
        ]);
    }

    // =========================
    // USER - AJUKAN PINJAMAN
    // =========================
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'jumlah' => 'required|integer|min:1|max:5',
        ]);

        $product = Product::findOrFail($request->product_id);

        if ($product->stock < $request->jumlah) {
            return response()->json(['message' => 'Jumlah melebihi stok barang yang tersedia.'], 400);
        }

        $loan = Loan::create([
            'user_id' => auth()->id(),
            'product_id' => $product->id,
            'jumlah' => $request->jumlah,
            'status' => 'pending',
            'loan_date' => now(),
        ]);

        return response()->json([
            'message' => 'Peminjaman berhasil diajukan.',
            'data' => $loan,
        ], 201);
    }

    // =========================
    // USER - DETAIL PRODUK
    // =========================
    public function show($id)
    {
        $product = Product::findOrFail($id);

        return response()->json([
            'status' => 'success',
            'data' => $product,
        ]);
    }

    // =========================
    // USER - PRODUK YANG TERSEDIA
    // =========================
    public function availableProducts()
    {
        $products = Product::where('stock', '>', 0)->get();

        return response()->json([
            'status' => 'success',
            'data' => $products,
        ]);
    }

    // =========================
    // USER - PENGEMBALIAN
    // =========================
    public function return($id)
    {
        $loan = Loan::where('id', $id)
                    ->where('user_id', auth()->id())
                    ->firstOrFail();

        if ($loan->status === 'returned') {
            return response()->json(['message' => 'Barang sudah dikembalikan.'], 400);
        }

        $loan->update([
            'status' => 'returned',
            'return_date' => now(),
        ]);

        $product = Product::find($loan->product_id);
        $product->increment('stock', $loan->jumlah);

        return response()->json(['message' => 'Barang berhasil dikembalikan.']);
    }

    // =========================
    // ADMIN - SETUJUI PINJAMAN
    // =========================
    public function adminApprove($id)
    {
        $loan = Loan::with('product')->findOrFail($id);

        if ($loan->status !== 'pending') {
            return response()->json(['message' => 'Hanya peminjaman yang pending yang bisa disetujui.'], 400);
        }

        if ($loan->product->stock < $loan->jumlah) {
            return response()->json(['message' => 'Stok tidak mencukupi untuk menyetujui peminjaman ini.'], 400);
        }

        $loan->product->decrement('stock', $loan->jumlah);
        $loan->update(['status' => 'approved']);

        return response()->json(['message' => 'Peminjaman telah disetujui.']);
    }

    // =========================
    // ADMIN - TOLAK / BATALKAN PINJAMAN
    // =========================
    public function adminCancel($id)
    {
        $loan = Loan::with('product')->findOrFail($id);

        if (in_array($loan->status, ['pending', 'approved'])) {
            if ($loan->status === 'approved') {
                $loan->product->increment('stock', $loan->jumlah);
            }

            $loan->update(['status' => 'rejected']);

            return response()->json(['message' => 'Peminjaman dibatalkan.']);
        }

        return response()->json(['message' => 'Tidak dapat membatalkan peminjaman yang sudah dikembalikan atau ditolak.'], 400);
    }

    // =========================
    // ADMIN - TERIMA PENGEMBALIAN BARANG
    // =========================
    public function adminReturn($id)
    {
        $loan = Loan::with('product')->findOrFail($id);

        if ($loan->status !== 'approved') {
            return response()->json(['message' => 'Hanya peminjaman yang disetujui yang bisa dikembalikan.'], 400);
        }

        $loan->update([
            'status' => 'returned',
            'return_date' => now(),
        ]);

        $loan->product->increment('stock', $loan->jumlah);

        return response()->json(['message' => 'Barang berhasil dikembalikan.']);
    }
}
