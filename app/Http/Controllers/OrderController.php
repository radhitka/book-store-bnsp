<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

/**
 * Display order history for authenticated users.
 */
class OrderController extends Controller
{
  /**
   * Show the current user's orders.
   */
  public function index()
  {
    /** @var \App\Models\User $user */
    $user = Auth::user();

    $orders = $user->orders()
      ->with('items.book')
      ->latest()
      ->paginate(10);

    return view('orders.index', compact('orders'));
  }
}
