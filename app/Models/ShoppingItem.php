<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShoppingItem extends Model
{
    protected $fillable = ['item_name', 'scheduled_date', 'is_completed'];
    protected $casts = ['is_completed' => 'boolean',];
}
