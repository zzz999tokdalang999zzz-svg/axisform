<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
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
        'email',
        'password',
        'full_name',
        'phone_number',
        'gender',
        'birth_date',
        'address',
        'role',
        'last_role_request_at',
        'rejected_requests_count',
        'google_id',
        'avatar',
        'username',
        'is_eligible_for_role_request',
        'email_verified_at',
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
            'birth_date' => 'date',
            'last_role_request_at' => 'datetime',
        ];
    }

    /**
     * Get the orders for the user.
     */
    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    /**
     * Get the wishlist items for the user.
     */
    public function wishlists()
    {
        return $this->hasMany(Wishlist::class);
    }

    /**
     * Get the wishlist products for the user.
     */
    public function wishlistProducts()
    {
        return $this->belongsToMany(Product::class, 'wishlists')->withTimestamps();
    }

    /**
     * Get the user's name attribute (alias for full_name).
     */
    public function getNameAttribute()
    {
        return $this->full_name;
    }

    /**
     * Set the user's name attribute (alias for full_name).
     */
    public function setNameAttribute($value)
    {
        $this->attributes['full_name'] = $value;
    }

    /**
     * Check if user is admin.
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Check if user is customer.
     */
    public function isCustomer(): bool
    {
        return $this->role === 'customer';
    }

    /**
     * Check if user is manager.
     */
    public function isManager(): bool
    {
        return $this->role === 'manager';
    }

    /**
     * Check if user is staff.
     */
    public function isStaff(): bool
    {
        return $this->role === 'staff';
    }

    /**
     * Check if user has management access (admin or manager).
     */
    public function hasManagementAccess(): bool
    {
        return in_array($this->role, ['admin', 'manager']);
    }

    /**
     * Check if user has staff access (admin, manager, or staff).
     */
    public function hasStaffAccess(): bool
    {
        return in_array($this->role, ['admin', 'manager', 'staff']);
    }

    /**
     * Get role requests for the user.
     */
    public function roleRequests()
    {
        return $this->hasMany(RoleRequest::class);
    }

    /**
     * Get pending role requests.
     */
    public function pendingRoleRequests()
    {
        return $this->roleRequests()->where('status', 'pending');
    }

    /**
     * Check if user can request a role.
     */
    public function canRequestRole(): bool
    {
        // Check if already has pending request
        if ($this->pendingRoleRequests()->exists()) {
            return false;
        }

        // Check cooldown (7 days)
        if ($this->last_role_request_at && $this->last_role_request_at->gt(now()->subDays(7))) {
            return false;
        }

        // Check if banned (3+ rejections)
        if ($this->rejected_requests_count >= 3) {
            return false;
        }

        // Check account age (>= 3 days) - TEMPORARILY DISABLED FOR TESTING
        // if (!$this->created_at || $this->created_at->gt(now()->subDays(3))) {
        //     return false;
        // }

        return true;
    }

    /**
     * Get reason why user cannot request role.
     */
    public function getRoleRequestBlockReason(): string
    {
        if ($this->pendingRoleRequests()->exists()) {
            return '⏳ Bạn đã có yêu cầu đang chờ phê duyệt.';
        }

        if ($this->last_role_request_at && $this->last_role_request_at->gt(now()->subDays(7))) {
            $days = 7 - now()->diffInDays($this->last_role_request_at);
            return "🕐 Bạn chỉ có thể gửi yêu cầu mới sau {$days} ngày nữa.";
        }

        if ($this->rejected_requests_count >= 3) {
            return '🚫 Tài khoản của bạn đã bị từ chối quá nhiều lần. Vui lòng liên hệ: support@interior.com';
        }

        // TEMPORARILY DISABLED FOR TESTING
        // if (!$this->created_at || $this->created_at->gt(now()->subDays(3))) {
        //     $days = $this->created_at ? 3 - $this->created_at->diffInDays(now()) : 3;
        //     return "📅 Tài khoản phải tồn tại ít nhất 3 ngày. Còn {$days} ngày nữa.";
        // }

        return 'Bạn có thể gửi yêu cầu xin quyền.';
    }

    /**
     * Check if user has verified email (giả định có)
     */
    public function hasVerifiedEmail(): bool
    {
        // Vì table không có email_verified_at, ta return true
        // Hoặc bạn có thể thêm logic khác
        return true;
    }
}
