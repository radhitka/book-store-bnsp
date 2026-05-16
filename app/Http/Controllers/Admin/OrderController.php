<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

/**
 * Display user orders for admin monitoring.
 */
class OrderController extends Controller
{
  /**
   * Available status options for admin updates.
   */
  private const STATUS_OPTIONS = ['pending', 'confirmed', 'paid', 'shipped', 'completed', 'cancelled'];

  /**
   * Show all orders with user and order items.
   */
  public function index()
  {
    $orders = Order::with(['user', 'items.book'])->latest()->paginate(10);

    return view('admin.orders.index', [
      'orders' => $orders,
      'statusOptions' => self::STATUS_OPTIONS,
    ]);
  }

  /**
   * Update order status from the admin list.
   */
  public function updateStatus(Request $request, Order $order)
  {
    $data = $request->validate([
      'status' => 'required|string|in:' . implode(',', self::STATUS_OPTIONS),
    ]);

    $order->update(['status' => $data['status']]);

    return back()->with('success', 'Status pesanan berhasil diperbarui.');
  }
}
