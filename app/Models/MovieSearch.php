<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MovieSearch extends Model
{
    use HasFactory;

    // Fields that can be mass assigned when saving search logs.
    protected $fillable = [
        'query',
        'search_by',
        'year',
        'type',
        'result_count',
    ];
}
