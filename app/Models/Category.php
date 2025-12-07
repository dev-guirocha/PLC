<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use HasFactory;

    /**
     * The database table used by the model.
     *
     * @var string
     */
    protected $table = 'categories';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'description',
        'image',
        'slug',
        'url'
    ];

    /**
     * Games Slotegrator
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function games() : HasMany
    {
        return $this->hasMany(Game::class);
    }

    /**
     * Accessor para URL - garante que use o domínio do .env
     * @return string
     */
    public function getUrlAttribute($value)
    {
        if (empty($value)) {
            return null;
        }
        
        // Se já é uma URL completa, retorna como está
        if (preg_match('/^https?:\/\//', $value)) {
            return $value;
        }
        
        // Se começa com /, adiciona o domínio base
        if (strpos($value, '/') === 0) {
            return rtrim(config('app.url'), '/') . $value;
        }
        
        // Caso contrário, adiciona o domínio base com /
        return rtrim(config('app.url'), '/') . '/' . ltrim($value, '/');
    }
}
