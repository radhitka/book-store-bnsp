<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Category;
use App\Models\Message;
use App\Models\Order;
use App\Models\User;

/**
 * Dashboard for admin — simple overview
 */
class DashboardController extends Controller
{
  /**
   * Show summary page for admin
   */
  public function index()
  {
    $books = Book::count();
    $categories = Category::count();
    $messages = Message::count();
    $orders = Order::count();
    $users = User::count();

    return view('admin.dashboard', compact('books', 'categories', 'messages', 'orders', 'users'));
  }
}
