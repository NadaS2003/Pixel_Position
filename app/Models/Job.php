<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Job extends Model
{
    /** @use HasFactory<\Database\Factories\JobFactory> */
    use HasFactory;
    protected $fillable = [
        'title',    // you can include other fields as needed
        'salary',
        'location',
        'schedule',
        'url',
        'tags',
        'featured',
    ];
    public function tag(string $name): void
    {
        $tag = Tag::query()->createOrFirst(['name' => $name]);
        $this->tags()->attach($tag);
    }

    public function tags(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(Tag::class);
    }
    public function employer(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Employer::class);
    }
}
