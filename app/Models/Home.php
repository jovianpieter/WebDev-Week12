<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Home extends Model
{
    use HasFactory;
    protected $table = 'home';
    protected $fillable = ['kampus'];

    public function abouts():HasMany
    {
        return $this->hasMany(Home::class,'kampus_id');
    }
}
