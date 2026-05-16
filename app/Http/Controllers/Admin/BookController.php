<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/**
 * Admin management for books
 */
class BookController extends Controller
{
  public function index()
  {
    $books = Book::with('category')->latest()->get();
    return view('admin.books.index', compact('books'));
  }

  public function create()
  {
    $categories = Category::all();
    return view('admin.books.create', compact('categories'));
  }

  public function store(Request $request)
  {
    $data = $request->validate([
      'title' => 'required|string',
      'category_id' => 'required|exists:categories,id',
      'price' => 'required|numeric',
      'stock' => 'required|integer',
      'cover' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048'
    ]);

    if ($request->hasFile('cover')) {
      $data['cover'] = $request->file('cover')->store('books', 'public');
    }

    Book::create($data + ['author' => $request->author, 'description' => $request->description]);
    return redirect()->route('admin.books.index')->with('success', 'Book added');
  }

  public function edit(Book $book)
  {
    $categories = Category::all();
    return view('admin.books.edit', compact('book', 'categories'));
  }

  public function update(Request $request, Book $book)
  {
    $data = $request->validate([
      'title' => 'required|string',
      'category_id' => 'required|exists:categories,id',
      'price' => 'required|numeric',
      'stock' => 'required|integer',
      'cover' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048'
    ]);

    if ($request->hasFile('cover')) {
      if ($book->cover) {
        Storage::disk('public')->delete($book->cover);
      }

      $data['cover'] = $request->file('cover')->store('books', 'public');
    }

    $book->update($data + ['author' => $request->author, 'description' => $request->description]);
    return redirect()->route('admin.books.index')->with('success', 'Book updated');
  }

  public function destroy(Book $book)
  {
    if ($book->cover) {
      Storage::disk('public')->delete($book->cover);
    }

    $book->delete();
    return back()->with('success', 'Book deleted');
  }
}
