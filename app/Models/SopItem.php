<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SopItem extends Model
{
    use HasFactory;

    protected $fillable = ['sop_id', 'title', 'content'];

    public function sop()
    {
        return $this->belongsTo(Sop::class);
    }

    public function visitLinks()
    {
        return $this->hasMany(VisitLink::class);
    }

    public function notes()
    {
        return $this->hasMany(Note::class);
    }
}
