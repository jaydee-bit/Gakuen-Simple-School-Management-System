<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'day',
        'time',
        'room',
    ];

    /**
     * A subject can be assigned to many users.
     */
    public function users()
    {
        return $this->belongsToMany(User::class)->withTimestamps();
    }
}
