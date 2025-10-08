<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    use HasFactory;

    protected $fillable = ['production_id', 'name', 'description'];

    public function production()
    {
        return $this->belongsTo(Production::class);
    }

    public function sops()
    {
        return $this->hasMany(Sop::class);
    }
}
