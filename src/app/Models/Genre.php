<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Genre extends Model
{
    protected $fillable = ['name'];

    // このジャンルのイベント
    public function events()
    {
        return $this->hasMany(Event::class);
    }
}
