<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class CheckoutController extends Controller
{
    public function index()
    {
        if (Auth::user()->isAdmin()) {
            return redirect('/admin/dashboard')->with('error', 'Admin tidak dapat berbelanja. Gunakan akun pembeli.');
        }

        $cartItems = CartItem::with('product.category')
            ->where('user_id', Auth::id())
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect('/cart')->with('error', 'Keranjang belanja Anda kosong.');
        }

        $total = $cartItems->sum(function ($item) {
            return $item->product->price * $item->quantity;
        });

        return view('checkout.index', compact('cartItems', 'total'));
    }

    public function process(Request $request)
    {
        if (Auth::user()->isAdmin()) {
            return redirect('/admin/dashboard')->with('error', 'Admin tidak dapat berbelanja. Gunakan akun pembeli.');
        }

        $request->validate([
            'shipping_address' => 'required|string|min:10',
            'payment_method' => 'required|in:transfer,cod',
            'notes' => 'nullable|string|max:500',
        ]);

        $cartItems = CartItem::with('product')
            ->where('user_id', Auth::id())
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect('/cart')->with('error', 'Keranjang belanja Anda kosong.');
        }

        DB::beginTransaction();
        try {
            $total = $cartItems->sum(function ($item) {
                return $item->product->price * $item->quantity;
            });

            $order = Order::create([
                'user_id' => Auth::id(),
                'order_number' => Order::generateOrderNumber(),
                'total_amount' => $total,
                'status' => 'pending',
                'payment_method' => $request->payment_method,
                'shipping_address' => $request->shipping_address,
                'notes' => $request->notes,
            ]);

            foreach ($cartItems as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'quantity' => $item->quantity,
                    'price' => $item->product->price,
                ]);

                $product = Product::find($item->product_id);
                $product->decrement('stock', $item->quantity);
                $product->increment('sold_count', $item->quantity);
            }

            CartItem::where('user_id', Auth::id())->delete();

            DB::commit();

            return redirect('/orders/' . $order->id)->with('success', 'Pesanan berhasil dibuat!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan saat memproses pesanan. Silakan coba lagi.');
        }
    }

    public function orders()
    {
        if (Auth::user()->isAdmin()) {
            return redirect('/admin/dashboard')->with('error', 'Admin tidak memiliki akses ke halaman pesanan pembeli.');
        }

        $orders = Order::with('items.product')
            ->where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();
        return view('orders.index', compact('orders'));
    }

    public function showOrder(Order $order)
    {
        if (Auth::user()->isAdmin()) {
            return redirect('/admin/dashboard')->with('error', 'Admin tidak memiliki akses ke halaman pesanan pembeli.');
        }

        if ($order->user_id !== Auth::id()) {
            abort(403);
        }
        $order->load('items.product');
        return view('orders.show', compact('order'));
    }

    public function uploadProof(Request $request, Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        if ($order->payment_method !== 'transfer') {
            return back()->with('error', 'Pembayaran ini tidak menggunakan transfer.');
        }

        $request->validate([
            'payment_proof' => 'required|image|mimes:jpg,jpeg,png|max:5120',
        ]);

        if ($order->payment_proof) {
            Storage::disk('public')->delete($order->payment_proof);
        }

        $path = $request->file('payment_proof')->store('payment-proofs', 'public');
        $order->update(['payment_proof' => $path]);

        return back()->with('success', 'Bukti pembayaran berhasil diupload. Menunggu verifikasi admin.');
    }

    public function receipt(Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        if ($order->status !== 'completed') {
            return back()->with('error', 'Struk hanya tersedia untuk pesanan yang sudah selesai.');
        }

        $order->load('items.product', 'user');

        $pdf = Pdf::loadView('orders.receipt', compact('order'));
        return $pdf->download('Struk-' . $order->order_number . '.pdf');
    }
}
