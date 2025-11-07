<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Student extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'dob',
        'address',
        'status',
    ];

    protected $casts = [
        'dob' => 'date',
    ];

    public function courses()
    {
        return $this->belongsToMany(Course::class)
            ->withPivot('total_fee', 'amount_paid', 'remaining_fee')
            ->withTimestamps();
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function getTotalFeesAttribute()
    {
        return $this->courses()->sum('course_student.total_fee');
    }

    public function getTotalPaidAttribute()
    {
        return $this->payments()->sum('amount_paid');
    }


    public function getRemainingBalanceAttribute()
    {
        return $this->courses()->sum('course_student.remaining_fee');
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeWithPendingBalance($query)
    {
        return $query->whereHas('courses', function ($q) {
            $q->where('course_student.remaining_fee', '>', 0);
        });
    }
}
