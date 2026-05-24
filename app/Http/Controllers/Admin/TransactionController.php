<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    /**
     * Menampilkan laporan transaksi dengan fitur pencarian & filter status.
     */
    public function index(Request $request)
    {
        $query = Transaction::with('event')->latest();

        // Filter berdasarkan kata kunci pencarian
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('order_id', 'like', "%{$search}%")
                  ->orWhere('customer_name', 'like', "%{$search}%")
                  ->orWhere('customer_email', 'like', "%{$search}%");
            });
        }

        // Filter berdasarkan status
        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        $transactions = $query->paginate(10)->withQueryString();

        // Statistik ringkasan
        $totalRevenue   = Transaction::where('status', 'success')->sum('total_price');
        $totalSuccess   = Transaction::where('status', 'success')->count();
        $totalPending   = Transaction::where('status', 'pending')->count();

        return view('admin.transactions.index', compact(
            'transactions',
            'totalRevenue',
            'totalSuccess',
            'totalPending'
        ));
    }

    /**
     * Menampilkan detail satu transaksi.
     */
    public function show(Transaction $transaction)
    {
        $transaction->load('event');
        return view('admin.transactions.show', compact('transaction'));
    }

    /**
     * Memperbarui status transaksi (misal dari Pending → Success/Expired).
     */
    public function updateStatus(Request $request, Transaction $transaction)
    {
        $request->validate([
            'status' => 'required|in:pending,success,expired,failed',
        ]);

        $transaction->update(['status' => $request->status]);

        return redirect()->route('admin.transactions.index')
            ->with('success', "Status transaksi #{$transaction->order_id} berhasil diubah.");
    }
}
