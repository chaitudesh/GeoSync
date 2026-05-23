<?php

namespace App\JsonApi\V1\Cities;

use LaravelJsonApi\Laravel\Http\Requests\ResourceRequest;
use LaravelJsonApi\Validation\Rule as JsonApiRule;

class CityRequest extends ResourceRequest
{
    public function rules(): array
    {
        $rules = [
            'name' => 'required|string|max:255',
        ];

        if ($this->isCreating()) {
            $rules['state'] = ['required', JsonApiRule::toOne()];
        }

        return $rules;
    }
}
