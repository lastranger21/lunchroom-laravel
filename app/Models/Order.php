<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $guarded = ['id'];
    public function customer() { return $this->belongsTo(User::class, 'customer_id'); }
    public function merchant() { return $this->belongsTo(MerchantProfile::class, 'merchant_id'); }
    public function menu() { return $this->belongsTo(Menu::class, 'menu_id'); }

}
