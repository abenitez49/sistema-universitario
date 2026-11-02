<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Alumno extends Model
{
    use HasFactory;

    protected $table = 'alumnos';

    protected $fillable = [
        'persona_id',
        'legajo',
    ];

    public function persona()
    {
        return $this->belongsTo(Persona::class);
    }

    public function materias()
    {
        return $this->belongsToMany(Materia::class, 'alumno_materia')
                    ->withPivot('turno')
                    ->withTimestamps();
    }

    public function asistencias()
    {
        return $this->hasMany(Asistencia::class);
    }
}