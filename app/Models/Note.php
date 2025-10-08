<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Note extends Model
{
    use HasFactory;

    protected $fillable = ['sop_item_id', 'content', 'user_id'];

    public function sopItem()
    {
        return $this->belongsTo(SopItem::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
