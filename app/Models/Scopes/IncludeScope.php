<?php

namespace App\Models\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;

class IncludeScope implements Scope
{
    /**
     * Apply the scope to a given Eloquent query builder.
     */
    public function apply(Builder $builder, Model $model): void
    {
        if (empty(request('include'))) {
        return;
        }

        $includes = explode(',', request('include'));

        $validIncludes = [];

        foreach ($includes as $relation) {
            if (method_exists($model, $relation)) {
                $validIncludes[] = $relation;
            }
        }

        if (!empty($validIncludes)) {
            $builder->with($validIncludes);
        }

    }
}
