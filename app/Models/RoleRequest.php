<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RoleRequest extends Model
{
    protected $fillable = [
        'user_id',
        'requested_role',
        'reason',
        'business_info',
        'id_card_number',
        'id_card_front',
        'id_card_back',
        'phone_verified',
        'business_license',
        'tax_code',
        'business_address',
        'business_phone',
        'status',
        'admin_note',
        'reviewed_by',
        'reviewed_at',
        'ip_address',
        'attempt_count',
    ];

    protected $casts = [
        'reviewed_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Relationships
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    // Scopes
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }

    public function scopeRecent($query)
    {
        return $query->latest('created_at');
    }

    // Helpers
    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }

    public function isRejected(): bool
    {
        return $this->status === 'rejected';
    }

    public function getRoleLabel(): string
    {
        return match($this->requested_role) {
            'affiliate' => '💼 Cộng Tác Viên (Affiliate)',
            'seller' => '🏪 Người bán (Seller)', // Backward compatibility
            'partner' => '🤝 Đối tác (Partner)', // Backward compatibility
            default => $this->requested_role,
        };
    }

    public function getStatusLabel(): string
    {
        return match($this->status) {
            'pending' => 'Chờ phê duyệt',
            'approved' => 'Đã phê duyệt',
            'rejected' => 'Đã từ chối',
            default => $this->status,
        };
    }

    public function getStatusBadgeClass(): string
    {
        return match($this->status) {
            'pending' => 'bg-warning text-dark',
            'approved' => 'bg-success',
            'rejected' => 'bg-danger',
            default => 'bg-secondary',
        };
    }
}
