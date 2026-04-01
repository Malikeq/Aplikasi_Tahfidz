<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentProgress extends Model
{
    use HasFactory;

    protected $table = 'student_progress';

    protected $fillable = [
        'student_id',
        'juz',
        'surah',
        'start_ayah',
        'end_ayah',
        'start_page',
        'end_page',
        'detail',
        'amount',
        'date',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }
}
