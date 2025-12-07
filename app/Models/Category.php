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
        
        $baseUrl = rtrim(config('app.url'), '/');
        
        // Se já é uma URL completa, verifica se precisa substituir o domínio
        if (preg_match('/^https?:\/\//', $value)) {
            // Extrai o caminho da URL
            $parsedUrl = parse_url($value);
            $path = isset($parsedUrl['path']) ? $parsedUrl['path'] : '';
            $query = isset($parsedUrl['query']) ? '?' . $parsedUrl['query'] : '';
            $fragment = isset($parsedUrl['fragment']) ? '#' . $parsedUrl['fragment'] : '';
            
            // Se o domínio não é o atual, substitui pelo domínio do .env
            $currentHost = parse_url($baseUrl, PHP_URL_HOST);
            $urlHost = isset($parsedUrl['host']) ? $parsedUrl['host'] : '';
            
            if ($urlHost !== $currentHost) {
                // Substitui o domínio antigo pelo domínio do .env
                return $baseUrl . $path . $query . $fragment;
            }
            
            return $value;
        }
        
        // Se começa com /, adiciona o domínio base
        if (strpos($value, '/') === 0) {
            return $baseUrl . $value;
        }
        
        // Caso contrário, adiciona o domínio base com /
        return $baseUrl . '/' . ltrim($value, '/');
    }
}
