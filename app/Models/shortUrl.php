<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
class shortUrl extends Model
{
    protected $fillable = ['short_url','long_url','clicks','user_id'];
    
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
