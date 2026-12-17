<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FranchiseInquiry extends Model
{
    protected $fillable = [
        'name',
        'email',
        'message',
    ];
}
