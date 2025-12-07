<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Form extends Model
{
    protected $fillable = ['name', 'slug', 'structure'];
    protected $casts = ['structure' => 'array'];

    public function submissions()
    {
        return $this->hasMany(FormSubmission::class);
    }
}