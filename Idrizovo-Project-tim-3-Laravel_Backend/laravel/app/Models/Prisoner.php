<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Prisoner extends Model
{
    use HasFactory;

    protected $fillable = [
        'full_name',
        'prison_number',
        'cell_number'
    ];

    public function visitRequests()
    {
        return $this->hasMany(VisitRequest::class);
    }
}