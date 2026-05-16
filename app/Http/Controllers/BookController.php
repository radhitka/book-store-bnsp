<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

/**
 * Public book listing and details for users
 */
class BookController extends Controller
{
  /**
   * Show list of books with optional search
   */
  public function index(Request $request)
  {
    $q = $request->query('q');
    $books = Book::when($q, function ($query, $q) {
      $query->where('title', 'like', "%{$q}%")->orWhere('author', 'like', "%{$q}%");
    })->with('category')->paginate(12);

    return view('books.index', compact('books', 'q'));
  }

  /**
   * Show book detail
   */
  public function show(Book $book)
  {
    return view('books.show', compact('book'));
  }
}
