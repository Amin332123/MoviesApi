<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\movielist;
class movie extends Model
{
    protected $fillable = [
        'title',
        'description',
        'release_year',
        'duration',
        'list_id'
    ];





    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function movielist()
    {
        return $this->belongsTo(movielist::class, 'list_id');
    }
}
