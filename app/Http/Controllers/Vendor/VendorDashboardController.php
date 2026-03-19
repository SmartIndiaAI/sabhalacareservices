<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VendorDashboardController extends Controller
{
    public function index(Request $request): View
    {
        $vendorId = $request->user()->id;

        $orders = Order::query()
            ->where('vendor_id', $vendorId)
            ->latest()
            ->take(50)
            ->get();

        $contacts = Contact::query()
            ->where('vendor_id', $vendorId)
            ->latest()
            ->take(50)
            ->get();

        return view('vendor.dashboard', compact('orders', 'contacts'));
    }

    public function updateOrderStatus(Request $request, Order $order)
    {
        $vendorId = $request->user()->id;

        if ($order->vendor_id !== $vendorId) {
            abort(403);
        }

        $validated = $request->validate([
            'status' => 'required|in:pending,shipping,out for delivery,delivered',
            'payment_status' => 'required|in:pending,success,paid',
        ]);

        $order->update([
            'status' => $validated['status'],
            'payment_status' => $validated['payment_status'],
        ]);

        return back()->with('success', 'Order and payment status updated successfully.');
    }
}

