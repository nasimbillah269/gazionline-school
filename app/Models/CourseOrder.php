<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CourseOrder extends Model
{
    protected $guarded = ['id'];
    protected $casts = ['verified_at' => 'datetime'];

    const STATUSES = ['pending' => 'Pending', 'confirmed' => 'Confirmed', 'hold' => 'On Hold', 'cancelled' => 'Cancelled'];
    const PAYMENT_STATUSES = ['unverified' => 'Unverified', 'verified' => 'Verified', 'invalid' => 'Invalid'];

    public function items()
    {
        return $this->hasMany(CourseOrderItem::class, 'order_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function verifier()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function methodName(): string
    {
        return ['bkash' => 'bKash', 'nagad' => 'Nagad', 'rocket' => 'Rocket', 'bank' => 'Bank Transfer', 'cod' => 'Cash on Delivery'][$this->payment_method] ?? ucfirst($this->payment_method);
    }

    /** Cash on delivery: the buyer pays the courier when the books arrive, so there is no transaction to check. */
    public function isCod(): bool
    {
        return $this->payment_method === 'cod';
    }
}
