<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VisitLink extends Model
{
    use HasFactory;

    protected $fillable = ['sop_item_id', 'url'];

    public function sopItem()
    {
        return $this->belongsTo(SopItem::class);
    }
}
