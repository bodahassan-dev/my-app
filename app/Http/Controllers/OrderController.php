<?php

namespace App\Http\Controllers;

class OrderController extends Controller
{
    public function index()
    {
        $orders = auth()->user()->orders()->latest()->get();

        return view('Front-End.orders', ['orders' => $orders]);
    }

    public function cancel($id)
    {
        $order = auth()->user()->orders()->findOrFail($id);

        $order->delete();

        return redirect('/my-orders');
    }
}