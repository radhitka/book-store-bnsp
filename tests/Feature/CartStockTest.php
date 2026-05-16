<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CartStockTest extends TestCase
{
  use RefreshDatabase;

  public function test_user_cannot_add_book_beyond_available_stock(): void
  {
    $user = User::factory()->create();
    $book = $this->createBook(['stock' => 2]);

    $this->actingAs($user)
      ->from(route('books.show', $book))
      ->post(route('cart.add', $book), ['quantity' => 2])
      ->assertRedirect(route('books.show', $book))
      ->assertSessionHas('success');

    $this->actingAs($user)
      ->from(route('books.show', $book))
      ->post(route('cart.add', $book), ['quantity' => 1])
      ->assertRedirect(route('books.show', $book))
      ->assertSessionHas('error', 'Stok tersedia untuk buku ini hanya 2 item');

    $this->assertSame(2, session('cart')[$book->id]['quantity']);
  }

  public function test_checkout_reduces_book_stock(): void
  {
    $user = User::factory()->create();
    $book = $this->createBook([
      'price' => 100000,
      'stock' => 5,
    ]);

    $response = $this->actingAs($user)
      ->withSession([
        'cart' => [
          $book->id => [
            'book' => $book->only(['id', 'title', 'price', 'cover']),
            'quantity' => 2,
          ],
        ],
      ])
      ->post(route('cart.checkout'));

    $response
      ->assertRedirect(route('books.index'))
      ->assertSessionHas('success');

    $this->assertDatabaseHas('books', [
      'id' => $book->id,
      'stock' => 3,
    ]);

    $this->assertDatabaseHas('orders', [
      'user_id' => $user->id,
      'payment_method' => 'payment_on_delivery',
      'status' => 'pending',
      'total' => '200000.00',
    ]);

    $this->assertDatabaseHas('order_items', [
      'book_id' => $book->id,
      'quantity' => 2,
      'price' => '100000.00',
    ]);
  }

  public function test_checkout_is_rejected_when_latest_stock_is_insufficient(): void
  {
    $user = User::factory()->create();
    $book = $this->createBook(['stock' => 1]);

    $response = $this->actingAs($user)
      ->from(route('cart.index'))
      ->withSession([
        'cart' => [
          $book->id => [
            'book' => $book->only(['id', 'title', 'price', 'cover']),
            'quantity' => 2,
          ],
        ],
      ])
      ->post(route('cart.checkout'));

    $response
      ->assertRedirect(route('cart.index'))
      ->assertSessionHas('error', 'Stok untuk "' . $book->title . '" tersisa 1 item');

    $this->assertDatabaseMissing('orders', [
      'user_id' => $user->id,
    ]);

    $this->assertDatabaseHas('books', [
      'id' => $book->id,
      'stock' => 1,
    ]);
  }

  private function createBook(array $attributes = []): Book
  {
    $category = Category::create([
      'name' => 'Novel',
      'slug' => 'novel',
    ]);

    return Book::create(array_merge([
      'category_id' => $category->id,
      'title' => 'Laravel Book',
      'author' => 'Demo Author',
      'description' => 'Demo description',
      'price' => 50000,
      'stock' => 5,
      'cover' => null,
    ], $attributes));
  }
}
