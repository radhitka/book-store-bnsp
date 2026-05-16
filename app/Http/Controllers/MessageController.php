<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Handle contact messages from users to admin
 */
class MessageController extends Controller
{
  /**
   * Show contact form
   */
  public function show()
  {
    return view('contact');
  }

  /**
   * Store message
   */
  public function store(Request $request)
  {
    $data = $request->validate([
      'subject' => 'required|string',
      'message' => 'required|string',
      'email' => 'nullable|email',
    ]);

    $data['user_id'] = Auth::id();
    Message::create($data);
    return back()->with('success', 'Message sent to admin');
  }
}
