<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    protected $guarded = ['id'];
    public function merchant() { return $this->belongsTo(MerchantProfile::class, 'merchant_id'); }

}
