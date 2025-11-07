<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;


    protected $fillable = [
        'student_id',
        'course_id',
        'amount_paid',
        'date_of_payment',
        'payment_type',
        'emi_number',
        'total_emis',
        'notes',
    ];

    protected $casts = [
        'amount_paid' => 'decimal:2',
        'date_of_payment' => 'date',
        'emi_number' => 'integer',
        'total_emis' => 'integer',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function scopeForMonth($query, $month, $year)
    {
        return $query->whereMonth('date_of_payment', $month)
            ->whereYear('date_of_payment', $year);
    }
}
