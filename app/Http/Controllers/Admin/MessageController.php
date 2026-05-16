<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Message;

/**
 * Display contact messages sent by users.
 */
class MessageController extends Controller
{
  /**
   * Show all messages.
   */
  public function index()
  {
    $messages = Message::with('user')->latest()->paginate(10);

    return view('admin.messages.index', compact('messages'));
  }
}
