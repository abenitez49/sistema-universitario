<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NotaMateria extends Model
{
    protected $table = 'notas_materia';

    protected $fillable = [
        'alumno_id',
        'materia_id',
        'profesor_id',
        'parcial_1',
        'rec_parcial_1',
        'parcial_2',
        'rec_parcial_2',
        'trabajo_practico',
        'rec_trabajo_practico',
        'examen_final',
        'rec_examen_final',
        'observaciones',
    ];

    public function alumno()
    {
        return $this->belongsTo(Alumno::class);
    }

    public function materia()
    {
        return $this->belongsTo(Materia::class);
    }

    public function profesor()
    {
        return $this->belongsTo(Profesor::class);
    }
}