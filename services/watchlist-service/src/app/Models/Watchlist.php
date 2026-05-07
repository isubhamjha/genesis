<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Watchlist extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'watchlists';
    protected $guarded = [];
    public    $timestamps = true;
}
