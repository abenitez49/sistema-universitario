<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Materia extends Model
{
    use HasFactory;

    protected $table = 'materias';

    protected $fillable = [
        'nombre',
        'codigo',
        'anio',
    ];

    public function profesores()
    {
        return $this->belongsToMany(Profesor::class, 'materia_profesor');
    }

    public function alumnos()
    {
        return $this->belongsToMany(Alumno::class, 'alumno_materia')
                    ->withPivot('turno')
                    ->withTimestamps();
    }

    public function asistencias()
    {
        return $this->hasMany(Asistencia::class);
    }
}