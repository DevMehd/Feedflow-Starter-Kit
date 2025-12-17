<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Survey extends Model
{
    use HasFactory;

    protected $table = 'surveys';
    public $timestamps = true;
    protected $fillable = [
        'id',
        'organization_id',
        'user_id',
        'title',
        'description',
        'start_date',
        'end_date',
        'is_anonymous',
        'created_at',
        'updated_at'
    ];
    protected $casts = [
    ];

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
