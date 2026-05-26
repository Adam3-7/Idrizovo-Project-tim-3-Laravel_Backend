<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class VisitRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'prisoner_id',
        'visit_date',
        'status'
    ];

    protected $casts = [
        'visit_date' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function prisoner()
    {
        return $this->belongsTo(Prisoner::class);
    }
}