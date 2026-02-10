<?php

namespace App\Models\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;

class SortScope implements Scope
{
    /**
     * Apply the scope to a given Eloquent query builder.
     */
    public function apply(Builder $builder, Model $model): void
    {
        // Aplicar Orden
        if (empty(request('sort'))) {
            return;
        }
        $sortField = request('sort');

        $sortArrays = explode(',',$sortField);

        foreach ($sortArrays as $sortArray) {
            $direcction = 'asc';

            if (substr($sortArray,0,1) == '-') {
                $direcction = 'desc';

                $sortArray = substr($sortArray,1);                    

            }

            $builder->orderBy($sortArray,$direcction);

        }
    }
}
