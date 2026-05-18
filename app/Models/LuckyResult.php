<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['access_link_id', 'random_number', 'result', 'amount'])]
class LuckyResult extends Model
{
    protected $fillable = [
        'access_link_id',
        'random_number',
        'result',
        'amount',
    ];

    public function accessLink()
    {
        return $this->belongsTo( AccessLink::class);
    }
}
