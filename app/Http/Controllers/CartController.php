<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * Simple cart controller — stores cart in session until checkout
 */
class CartController extends Controller
{
  public function index()
  {
    $cart = session('cart', []);
    return view('cart.index', compact('cart'));
  }

  /**
   * Add a book to cart (session)
   */
  public function add(Request $request, Book $book)
  {
    $cart = session('cart', []);
    $qty = max(1, (int) $request->input('quantity', 1));
    $currentQuantity = $cart[$book->id]['quantity'] ?? 0;
    $nextQuantity = $currentQuantity + $qty;

    if ($book->stock < 1) {
      return back()->with('error', 'Stok buku ini sedang habis');
    }

    if ($nextQuantity > $book->stock) {
      return back()->with('error', 'Stok tersedia untuk buku ini hanya ' . $book->stock . ' item');
    }

    if (isset($cart[$book->id])) {
      $cart[$book->id]['quantity'] = $nextQuantity;
    } else {
      $cart[$book->id] = [
        'book' => $book->only(['id', 'title', 'price', 'cover']),
        'quantity' => $qty,
      ];
    }

    session(['cart' => $cart]);
    return back()->with('success', 'Book added to cart');
  }

  /**
   * Checkout using "Payment at Delivery" — create order
   */
  public function checkout(Request $request)
  {
    $user = Auth::user();
    if (! $user) {
      return redirect()->route('login')->with('error', 'Please login first');
    }

    $cart = session('cart', []);
    if (empty($cart)) {
      return back()->with('error', 'Cart is empty');
    }

    DB::beginTransaction();

    try {
      $books = Book::whereIn('id', array_keys($cart))
        ->lockForUpdate()
        ->get()
        ->keyBy('id');

      $total = 0;

      foreach ($cart as $item) {
        $bookId = (int) $item['book']['id'];
        $quantity = (int) $item['quantity'];
        $book = $books->get($bookId);

        if (! $book) {
          DB::rollBack();
          return back()->with('error', 'Salah satu buku di keranjang sudah tidak tersedia');
        }

        if ($quantity > $book->stock) {
          DB::rollBack();
          return back()->with('error', 'Stok untuk "' . $book->title . '" tersisa ' . $book->stock . ' item');
        }

        $total += $book->price * $quantity;
      }

      $order = Order::create([
        'user_id' => $user->id,
        'total' => $total,
        'payment_method' => 'payment_on_delivery',
        'status' => 'pending',
      ]);

      foreach ($cart as $item) {
        $bookId = (int) $item['book']['id'];
        $quantity = (int) $item['quantity'];
        $book = $books->get($bookId);

        OrderItem::create([
          'order_id' => $order->id,
          'book_id' => $book->id,
          'quantity' => $quantity,
          'price' => $book->price,
        ]);

        $book->stock -= $quantity;
        $book->save();
      }

      DB::commit();
    } catch (\Throwable $exception) {
      DB::rollBack();
      throw $exception;
    }

    session()->forget('cart');
    return redirect()->route('books.index')->with('success', 'Order placed — pay on delivery');
  }
}
