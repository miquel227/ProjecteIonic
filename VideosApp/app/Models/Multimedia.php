<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Multimedia extends Model
{
    /**
     * Els atributs que es poden assignar de forma massiva.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'title',
        'file_path',
        'file_type',
    ];
}