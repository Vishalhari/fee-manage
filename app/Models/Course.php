<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Course extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'duration',
        'fee_per_month',
    ];

    protected $casts = [
        'duration' => 'integer',
        'fee_per_month' => 'decimal:2',
    ];


    public function students()
    {
        return $this->belongsToMany(Student::class)
            ->withPivot('total_fee', 'amount_paid', 'remaining_fee')
            ->withTimestamps();
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function getTotalFeeAttribute()
    {
        return $this->duration * $this->fee_per_month;
    }

    public function getEnrolledStudentsCountAttribute()
    {
        return $this->students()->count();
    }
    
}
