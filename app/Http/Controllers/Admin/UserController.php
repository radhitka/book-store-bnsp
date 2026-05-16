<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;

/**
 * Display registered users for admin monitoring.
 */
class UserController extends Controller
{
  /**
   * Show all registered users.
   */
  public function index()
  {
    $users = User::latest()->paginate(10);

    return view('admin.users.index', compact('users'));
  }
}
