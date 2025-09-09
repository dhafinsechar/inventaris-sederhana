<?php

namespace App\Http\Controllers;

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
        if (Auth::user()->hasRole('admin')) {
            $loans = Loan::with('user', 'product')->latest()->get();
            return view('pages.loans.admin.index', compact('loans'));
        }

        $loans = Loan::with('product')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('pages.loans.user.index', compact('loans'));
    }

    // =========================
    // USER - FORM & AJUKAN PINJAMAN
    // =========================
    public function create()
    {
        $products = Product::where('status', 'tersedia')->get();
        return view('pages.loans.user.create', compact('products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'jumlah' => 'required|integer|min:1|max:5',
        ]);

        $product = Product::findOrFail($request->product_id);

        if ($product->stock < $request->jumlah) {
            return back()->withErrors(['Jumlah melebihi stok barang yang tersedia.']);
        }

        // Tidak kurangi stok di sini karena masih pending
        Loan::create([
            'user_id' => auth()->id(),
            'product_id' => $product->id,
            'jumlah' => $request->jumlah,
            'status' => 'pending',
            'loan_date' => now(),
        ]);

        return redirect()->route('loans.index')->with('success', 'Peminjaman berhasil diajukan.');
    }

    public function show($id)
    {
        $product = Product::findOrFail($id);
        return view('pages.loans.user.show', compact('product'));
    }

    public function availableProducts()
    {
        $products = Product::where('stock', '>', 0)->paginate(10);
        return view('pages.loans.user.available', compact('products'));
    }

    // =========================
    // USER - PENGEMBALIAN
    // =========================
    public function return($id)
    {
        $loan = Loan::where('id', $id)->where('user_id', auth()->id())->firstOrFail();

        if ($loan->status == 'returned') {
            return back()->withErrors(['Barang sudah dikembalikan.']);
        }

        $loan->status = 'returned';
        $loan->return_date = now();
        $loan->save();

        // Tambah stok kembali
        $product = Product::find($loan->product_id);
        $product->stock += $loan->jumlah;
        $product->save();

        return back()->with('success', 'Barang berhasil dikembalikan.');
    }

    // =========================
    // ADMIN - LIHAT SEMUA PINJAMAN
    // =========================
    public function adminIndex()
    {
        $loans = Loan::with(['user', 'product'])->latest()->paginate(10);
        return view('pages.loans.admin.index', compact('loans'));
    }

    // =========================
    // ADMIN - SETUJUI PEMINJAMAN
    // =========================
    public function adminApprove($id)
    {
        $loan = Loan::with('product')->findOrFail($id);

        if ($loan->status !== 'pending') {
            return back()->with('error', 'Hanya peminjaman yang pending yang bisa disetujui.');
        }

        if ($loan->product->stock < $loan->jumlah) {
            return back()->with('error', 'Stok tidak mencukupi untuk menyetujui peminjaman ini.');
        }

        // Kurangi stok saat disetujui
        $loan->product->stock -= $loan->jumlah;
        $loan->product->save();

        $loan->status = 'approved';
        $loan->save();

        return back()->with('success', 'Peminjaman telah disetujui.');
    }

    // =========================
    // ADMIN - TOLAK / BATALKAN
    // =========================
    public function adminCancel($id)
    {
        $loan = Loan::findOrFail($id);

        if (in_array($loan->status, ['pending', 'approved'])) {
            if ($loan->status === 'approved') {
                $loan->product->stock += $loan->jumlah;
                $loan->product->save();
            }

            $loan->status = 'rejected';
            $loan->save();

            return back()->with('success', 'Peminjaman dibatalkan.');
        }

        return back()->with('error', 'Tidak dapat membatalkan peminjaman yang sudah dikembalikan atau ditolak.');
    }

    // =========================
    // ADMIN - PENGEMBALIAN BARANG
    // =========================
    public function adminReturn($id)
    {
        $loan = Loan::with('product')->findOrFail($id);

        if ($loan->status !== 'approved') {
            return back()->with('error', 'Hanya peminjaman yang disetujui yang bisa dikembalikan.');
        }

        $loan->status = 'returned';
        $loan->return_date = now();
        $loan->save();

        $loan->product->stock += $loan->jumlah;
        $loan->product->save();

        return back()->with('success', 'Barang berhasil dikembalikan.');
    }
}
