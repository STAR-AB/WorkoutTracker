<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Exercice extends Model
{
    protected $fillable = [
        'category_id',
        'name',
        'video_url',
        'description',
    ];
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
    public function workoutSessions()
    {
        return $this->belongsToMany(WorkoutSession::class)
            ->withPivot('sets', 'reps', 'weight' , 'calories_burned')
            ->withTimestamps();
    }
}
