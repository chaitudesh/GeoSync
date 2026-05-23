<?php

namespace App\JsonApi\V1\States;

use LaravelJsonApi\Laravel\Http\Requests\ResourceRequest;
use LaravelJsonApi\Validation\Rule as JsonApiRule;

class StateRequest extends ResourceRequest
{
    public function rules(): array
    {
        $rules = [
            'name' => 'required|string|max:255',
        ];

        if ($this->isCreating()) {
            $rules['country'] = ['required', JsonApiRule::toOne()];
        }

        return $rules;
    }
}
