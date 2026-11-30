<?php

namespace App\Http\Controllers;

use App\Customer;
use App\EvidencePhoto;
use App\Material;
use App\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $this->authorize('view-orders');

        $filters = $request->validate([
            'invoice_number' => 'nullable|string|max:30',
            'customer_number' => 'nullable|string|max:30',
            'date' => 'nullable|date',
            'status' => ['nullable', Rule::in(Order::STATUSES)],
        ]);

        $orders = Order::with('customer')
            ->when($filters['invoice_number'] ?? null, function ($query, $invoiceNumber) {
                $query->where('invoice_number', 'like', '%'.$invoiceNumber.'%');
            })
            ->when($filters['customer_number'] ?? null, function ($query, $customerNumber) {
                $query->whereHas('customer', function ($customerQuery) use ($customerNumber) {
                    $customerQuery->where('customer_number', 'like', '%'.$customerNumber.'%');
                });
            })
            ->when($filters['date'] ?? null, function ($query, $date) {
                $query->whereDate('order_date', $date);
            })
            ->when($filters['status'] ?? null, function ($query, $status) {
                $query->where('status', $status);
            })
            ->orderByDesc('order_date')
            ->orderByDesc('id')
            ->get();

        return view('orders.index', [
            'orders' => $orders,
            'filters' => $filters,
            'statuses' => Order::STATUSES,
        ]);
    }

    public function create()
    {
        $this->authorize('create-orders');

        return view('orders.create', $this->formData());
    }

    public function store(Request $request)
    {
        $this->authorize('create-orders');
        $validated = $this->validatedOrder($request);

        $order = DB::transaction(function () use ($validated) {
            $order = Order::create([
                'invoice_number' => $validated['invoice_number'],
                'customer_id' => $validated['customer_id'],
                'created_by' => Auth::id(),
                'order_date' => $validated['order_date'],
                'delivery_address' => $validated['delivery_address'],
                'notes' => $validated['notes'] ?? null,
                'status' => Order::STATUS_ORDERED,
            ]);

            $order->details()->create([
                'material_id' => $validated['material_id'],
                'quantity' => $validated['quantity'],
            ]);

            return $order;
        });

        return redirect()->route('orders.show', $order)->with('success', 'Order created successfully.');
    }

    public function show(Order $order)
    {
        $this->authorize('view-orders');
        $order->load(['customer', 'creator.role', 'details.material', 'evidencePhotos.uploader']);

        return view('orders.show', compact('order'));
    }

    public function edit(Order $order)
    {
        $this->authorize('edit-orders');
        $order->load('details');

        return view('orders.edit', array_merge($this->formData(), compact('order')));
    }

    public function update(Request $request, Order $order)
    {
        $this->authorize('edit-orders');
        $validated = $this->validatedOrder($request, $order);

        DB::transaction(function () use ($validated, $order) {
            $order->update([
                'invoice_number' => $validated['invoice_number'],
                'customer_id' => $validated['customer_id'],
                'order_date' => $validated['order_date'],
                'delivery_address' => $validated['delivery_address'],
                'notes' => $validated['notes'] ?? null,
            ]);

            $order->details()->delete();
            $order->details()->create([
                'material_id' => $validated['material_id'],
                'quantity' => $validated['quantity'],
            ]);

        });

        return redirect()->route('orders.show', $order)->with('success', 'Order updated successfully.');
    }

    public function destroy(Order $order)
    {
        $this->authorize('archive-orders');
        $order->delete();

        return redirect()->route('orders.index')->with('success', 'Order archived successfully.');
    }

    private function formData()
    {
        return [
            'customers' => Customer::orderBy('name')->get(),
            'materials' => Material::orderBy('name')->get(),
        ];
    }

    public function updateStatus(Request $request, Order $order)
    {
        $this->authorize('update-order-status', $order);

        $rules = [
            'status' => ['required', Rule::in(Order::STATUSES)],
            'evidence_photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ];

        if (auth()->user()->hasRole('Route') && $order->nextStatus() === Order::STATUS_DELIVERED) {
            $rules['evidence_photo'] = 'required|image|mimes:jpg,jpeg,png,webp|max:5120';
        }

        $validated = $request->validate($rules);

        if ($validated['status'] !== $order->nextStatus()) {
            throw ValidationException::withMessages([
                'status' => 'The order can only move to the next status in the process.',
            ]);
        }

        if ($request->hasFile('evidence_photo')) {
            $this->authorize('upload-evidence', $order);
        }

        DB::transaction(function () use ($request, $order, $validated) {
            $order->update(['status' => $validated['status']]);

            if ($request->hasFile('evidence_photo')) {
                $this->saveEvidence($request, $order, EvidencePhoto::TYPE_DELIVERY);
            }
        });

        return redirect()->route('orders.show', $order)->with('success', 'Order status updated successfully.');
    }

    public function storeEvidence(Request $request, Order $order)
    {
        $this->authorize('upload-evidence', $order);

        $request->validate([
            'evidence_photo' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        $type = $order->status === Order::STATUS_DELIVERED
            ? EvidencePhoto::TYPE_DELIVERY
            : EvidencePhoto::TYPE_LOADED;

        $this->saveEvidence($request, $order, $type);

        return redirect()->route('orders.show', $order)->with('success', 'Photographic evidence uploaded successfully.');
    }

    private function validatedOrder(Request $request, Order $order = null)
    {
        $invoiceRule = Rule::unique('orders', 'invoice_number');
        if ($order) {
            $invoiceRule->ignore($order->id);
        }

        return $request->validate([
            'invoice_number' => ['required', 'string', 'max:30', $invoiceRule],
            'customer_id' => 'required|exists:customers,id',
            'order_date' => 'required|date',
            'delivery_address' => 'required|string|max:255',
            'notes' => 'nullable|string',
            'material_id' => 'required|exists:materials,id',
            'quantity' => 'required|integer|min:1',
        ]);
    }

    private function saveEvidence(Request $request, Order $order, $type)
    {
        $path = $request->file('evidence_photo')->store('order-evidence', 'public');

        $order->evidencePhotos()->create([
            'uploaded_by' => Auth::id(),
            'type' => $type,
            'file_path' => $path,
            'uploaded_at' => now(),
        ]);
    }
}
