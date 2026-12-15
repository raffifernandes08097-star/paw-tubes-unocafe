<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Transaction extends Model
{
    use HasFactory;

    public const STATUS_MENUNGGU = 'menunggu'; // Menunggu Pembayaran
    public const STATUS_DIBUAT = 'dibuat';     // Sedang Dibuat
    public const STATUS_SELESAI = 'selesai';   // Selesai

    public const METHODS = ['cash', 'qris', 'transfer'];

    /** Urutan status; status hanya boleh maju, tidak boleh mundur. */
    public const STATUS_ORDER = [
        self::STATUS_MENUNGGU => 1,
        self::STATUS_DIBUAT => 2,
        self::STATUS_SELESAI => 3,
    ];

    protected $fillable = [
        'invoice_code',
        'branch_id',
        'user_id',
        'customer_name',
        'total_amount',
        'paid_amount',
        'change_amount',
        'payment_method',
        'status',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'total_amount' => 'decimal:2',
            'paid_amount' => 'decimal:2',
            'change_amount' => 'decimal:2',
        ];
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function details(): HasMany
    {
        return $this->hasMany(TransactionDetail::class);
    }

    /** Alias dari details(), dipakai oleh view nota (show.blade.php). */
    public function items(): HasMany
    {
        return $this->details();
    }

    /** Waktu transaksi = created_at (tabel tidak punya kolom transaction_date). */
    protected function transactionDate(): Attribute
    {
        return Attribute::get(fn () => $this->created_at);
    }

    protected function statusLabel(): Attribute
    {
        return Attribute::get(fn () => match ($this->status) {
            self::STATUS_MENUNGGU => 'Menunggu Pembayaran',
            self::STATUS_DIBUAT => 'Sedang Dibuat',
            self::STATUS_SELESAI => 'Selesai',
            default => ucfirst((string) $this->status),
        });
    }
}
