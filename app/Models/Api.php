<?php

namespace App\Models;

use App\Models\Scopes\FilterScope;
use App\Models\Scopes\IncludeScope;
use App\Models\Scopes\SelectScope;
use App\Models\Scopes\SortScope;
use Illuminate\Database\Eloquent\Model;

class Api extends Model
{
    protected static function booted(): void
    {
        static::addGlobalScope(new FilterScope);
        static::addGlobalScope(new IncludeScope);
        static::addGlobalScope(new SortScope);
        static::addGlobalScope(new SelectScope);
    }

    public function scopeGetOrPaginate($query)
    {
        // Crear coleccion
        if (request('perPage')) {
            return $query->paginate(request('perPage'));
        } 
        return $query->get();

    }

}
