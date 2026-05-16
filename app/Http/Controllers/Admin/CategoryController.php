<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

/**
 * Simple CRUD for categories used by Admin
 */
class CategoryController extends Controller
{
  /**
   * List categories
   */
  public function index()
  {
    $categories = Category::latest()->get();
    return view('admin.categories.index', compact('categories'));
  }

  /**
   * Store new category
   */
  public function store(Request $request)
  {
    $request->validate(['name' => 'required|string|max:255']);
    Category::create(['name' => $request->name]);
    return redirect()->route('admin.categories.index')->with('success', 'Category added');
  }

  /**
   * Update category
   */
  public function update(Request $request, Category $category)
  {
    $request->validate(['name' => 'required|string|max:255']);
    $category->update(['name' => $request->name]);
    return back()->with('success', 'Category updated');
  }

  /**
   * Delete category
   */
  public function destroy(Category $category)
  {
    $category->delete();
    return back()->with('success', 'Category deleted');
  }
}
