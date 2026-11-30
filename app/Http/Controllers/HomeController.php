<?php

namespace App\Http\Controllers;

use App\Order;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        return view('home');
    }

    public function search(Request $request)
    {
        $validated = $request->validate([
            'customer_number' => 'required|string|max:30',
            'invoice_number' => 'required|string|max:30',
        ]);

        $order = Order::with(['customer', 'details.material', 'evidencePhotos' => function ($query) {
            $query->orderByDesc('uploaded_at');
        }])
            ->where('invoice_number', $validated['invoice_number'])
            ->whereHas('customer', function ($query) use ($validated) {
                $query->where('customer_number', $validated['customer_number']);
            })
            ->first();

        if (!$order) {
            return redirect()->route('home')
                ->withInput()
                ->withErrors(['search' => 'No order matches that customer number and invoice number.']);
        }

        return view('public.order-result', compact('order'));
    }
}
