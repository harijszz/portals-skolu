<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Subject extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'name', 'teacher', 'semester', 'credits', 'passing_grade'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function grades(): HasMany
    {
        return $this->hasMany(Grade::class);
    }

    public function average(): ?float
    {
        if ($this->grades->isEmpty()) {
            return null;
        }

        return round($this->grades->avg(fn ($g) => (float) $g->value), 2);
    }

    public function willPass(): ?bool
    {
        $avg = $this->average();
        if ($avg === null) {
            return null;
        }

        return $avg >= $this->passing_grade;
    }
}
