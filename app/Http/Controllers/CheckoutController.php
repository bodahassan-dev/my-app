<?php

namespace App\Http\Controllers;

use App\Models\Coupon;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);

        return view('Front-End.checkout', ['cart' => $cart]);
    }

    public function store(Request $request)
    {
        $cart = session()->get('cart', []);

        if (! $cart) {
            return redirect('/cart');
        }

        $data = $request->validate([
            'customer_name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'required|string|max:30',
            'address' => 'required|string',
            'coupon_code' => 'nullable|string|max:50',
        ]);

        $coupon = null;

        if (! empty($data['coupon_code'])) {
            $coupon = Coupon::where('code', $data['coupon_code'])->where('active', 1)->first();

            if (! $coupon) {
                return back()->withInput()->with('error', 'الكوبون ده مش موجود أو مش فعّال.');
            }
        }

        try {
            DB::transaction(function () use ($cart, $data, $coupon) {
                $total = 0;
                $lines = [];

                foreach ($cart as $id => $item) {
                    $product = Product::lockForUpdate()->find($id);

                    if (! $product || $product->stock < $item['qty']) {
                        throw new \Exception('out of stock');
                    }

                    $product->stock = $product->stock - $item['qty'];
                    $product->save();

                    $lines[] = [
                        'product_name' => $product->name,
                        'price' => $product->price,
                        'qty' => $item['qty'],
                    ];

                    $total += $product->price * $item['qty'];
                }

                $discount = 0;

                if ($coupon) {
                    $discount = $coupon->type === 'percent'
                        ? round($total * $coupon->value / 100)
                        : (int) $coupon->value;

                    $discount = min($discount, $total);
                }

                $order = Order::create([
                    'user_id' => auth()->id(),
                    'customer_name' => $data['customer_name'],
                    'email' => $data['email'],
                    'phone' => $data['phone'],
                    'address' => $data['address'],
                    'total' => $total - $discount,
                    'discount' => $discount,
                    'coupon_code' => $coupon ? $coupon->code : null,
                    'payment_method' => request()->input('payment_method', 'cod'),
                ]);

                foreach ($lines as $line) {
                    $order->items()->create($line);
                }
            });
        } catch (\Exception $e) {
            return redirect('/cart')->with('error', $e->getMessage());
        }

        session()->forget('cart');

        return redirect('/cart')->with('success', 'Order placed successfully!');
    }
}