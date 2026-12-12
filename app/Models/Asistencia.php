<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Asistencia extends Model
{
    use HasFactory;

    protected $table = 'asistencias';

    protected $fillable = [
        'alumno_id',
        'materia_id',
        'fecha',
        'turno',
        'hora_1',
        'hora_2',
        'hora_3',
        'hora_4',
        'porcentaje',
    ];

    protected $casts = [
        'fecha' => 'date',
        'porcentaje' => 'decimal:2',
    ];

    public function alumno()
    {
        return $this->belongsTo(Alumno::class);
    }

    public function materia()
    {
        return $this->belongsTo(Materia::class);
    }
}