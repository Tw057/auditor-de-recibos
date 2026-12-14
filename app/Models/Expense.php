<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Expense extends Model
{
    use HasFactory;

    public const STATUS_PENDING = 'pending';

    public const STATUS_APPROVED = 'approved';

    public const STATUS_REJECTED = 'rejected';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'category_id',
        'receipt_path',
        'status',
        'rejection_reason',
        'merchant_name',
        'amount',
        'receipt_date',
        'receipt_time',
        'receipt_code',
        'items_list',
    ];

    /**
     * Valores padrão dos atributos (espelha o default do banco).
     *
     * @var array<string, mixed>
     */
    protected $attributes = [
        'status' => self::STATUS_PENDING,
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'receipt_date' => 'date',
            'items_list' => 'array',
        ];
    }

    /**
     * Funcionário que registrou o gasto.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Categoria do gasto (define o limite liberado).
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}
