<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Book model
 */
class Book extends Model
{
  use HasFactory;

  protected $fillable = [
    'category_id',
    'title',
    'author',
    'description',
    'price',
    'stock',
    'cover'
  ];

  /**
   * Category relation
   */
  public function category()
  {
    return $this->belongsTo(Category::class);
  }
}
