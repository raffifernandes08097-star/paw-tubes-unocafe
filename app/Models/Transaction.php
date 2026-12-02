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

    public const STATUS_MENUNGGU = 'menunggu';   // Menunggu Pembayaran
    public const STATUS_DIBUAT   = 'dibuat';     // Sedang Dibuat
    public const STATUS_SELESAI  = 'selesai';    // Selesai

    public const METHOD_CASH     = 'cash';
    public const METHOD_TRANSFER = 'transfer';

    /** Urutan perubahan status yang diperbolehkan (hanya maju satu langkah). */
    public const STATUS_FLOW = [
        self::STATUS_MENUNGGU => self::STATUS_DIBUAT,
        self::STATUS_DIBUAT   => self::STATUS_SELESAI,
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
    ];

    protected function casts(): array
    {
        return [
            'total_amount'  => 'decimal:2',
            'paid_amount'   => 'decimal:2',
            'change_amount' => 'decimal:2',
        ];
    }

    /* ---------------------------------------------------------------- Relasi */

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    /** Kasir/staf yang mencatat transaksi. */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function details(): HasMany
    {
        return $this->hasMany(TransactionDetail::class);
    }

    /* -------------------------------------------------------------- Helper */

    /** Status berikutnya, atau null jika sudah Selesai. */
    public function nextStatus(): ?string
    {
        return self::STATUS_FLOW[$this->status] ?? null;
    }

    protected function statusLabel(): Attribute
    {
        return Attribute::get(fn () => match ($this->status) {
            self::STATUS_MENUNGGU => 'Menunggu Pembayaran',
            self::STATUS_DIBUAT   => 'Sedang Dibuat',
            self::STATUS_SELESAI  => 'Selesai',
            default               => ucfirst((string) $this->status),
        });
    }

    protected function paymentLabel(): Attribute
    {
        return Attribute::get(fn () => $this->payment_method === self::METHOD_CASH ? 'Cash' : 'Transfer');
    }
}
