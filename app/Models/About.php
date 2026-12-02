<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class About extends Model
{
    use HasFactory;
    protected $table = 'about';
    protected $fillable = ['Title','Semester','Progress akademik'];

    public function kampus():BelongsTo
    {
        return $this->belongsTo(Home::class);
    }
}
