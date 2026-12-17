<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MerchantProfile extends Model
{
    protected $guarded = ['id'];
    public function user() { return $this->belongsTo(User::class); }
    public function menus() { return $this->hasMany(Menu::class, 'merchant_id'); }
    public function orders() { return $this->hasMany(Order::class, 'merchant_id'); }
}
