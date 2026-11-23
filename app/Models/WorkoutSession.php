<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkoutSession extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'date',
        'start_time',
        'duration',
        'calories_burned',
    ];
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function exercices()
    {
    return $this->belongsToMany(Exercice::class)
    ->withPivot('sets', 'reps', 'weight' , 'calories_burned')
    ->withTimestamps();
    }
}
