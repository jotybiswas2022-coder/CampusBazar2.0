<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'is_admin',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class, 'seller_id');
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class, 'buyer_id');
    }

    public function sales()
    {
        return OrderItem::where('seller_id', $this->id)->with('order', 'product')->latest();
    }

    public function conversations()
    {
        return Conversation::where('buyer_id', $this->id)
            ->orWhere('seller_id', $this->id)
            ->with(['buyer', 'seller', 'product'])
            ->latest('last_message_at');
    }

    public function awaitingSalesCount(): int
    {
        return OrderItem::where('seller_id', $this->id)
            ->whereNull('sold_at')
            ->whereHas('order', fn ($q) => $q->where('status', '!=', 'cancelled'))
            ->count();
    }

    public function unreadMessages(): int
    {
        return Message::whereHas('conversation', function ($q) {
            $q->where('buyer_id', $this->id)->orWhere('seller_id', $this->id);
        })->where('sender_id', '!=', $this->id)->whereNull('read_at')->count();
    }
}
