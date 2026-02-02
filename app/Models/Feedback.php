<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory; // ✅ Import this
use Illuminate\Database\Eloquent\Model;

class Feedback extends Model
{
    //
     use HasFactory;
    protected $table = 'feedbacks';

    // Allow these fields to be mass assigned
    protected $fillable = [
        'user_id',
        'subject',
        'message',
        'status'
    ];
    
    public function user() {
    return $this->belongsTo(User::class);
    }
}
