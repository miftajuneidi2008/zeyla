<?php

namespace App\Models;

use Database\Factories\ProjectFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    /** @use HasFactory<ProjectFactory> */
    use HasFactory;

    protected $fillable = [
        'title',
        'image_path',
        'description',
    ];

    /** Public URL of the project image (needs `php artisan storage:link`). */
    public function imageUrl(): string
    {
        return asset('storage/'.$this->image_path);
    }
}
