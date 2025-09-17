<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = ['payment_type', 'user_id', 'amount', 'payment_date', 'next_renew_date'];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
