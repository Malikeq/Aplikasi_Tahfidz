<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'nik',
        'user_id',
        'birth_date',
        'class',
    ];

    protected $rules = [
        'nik' => 'required|string|size:10|unique:students,nik|regex:/^[0-9]+$/',
    ];

    public function parentUser()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function progresses()
    {
        return $this->hasMany(StudentProgress::class);
    }

    public function progress()
    {
        return $this->hasMany(StudentProgress::class);
    }
}
