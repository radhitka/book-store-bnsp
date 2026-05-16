<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Message model — user messages to admin
 */
class Message extends Model
{
  use HasFactory;

  protected $fillable = ['user_id', 'email', 'subject', 'message'];

  public function user()
  {
    return $this->belongsTo(User::class);
  }
}
