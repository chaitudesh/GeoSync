<?php

namespace App\JsonApi\V1\Countries;

use LaravelJsonApi\Laravel\Http\Requests\ResourceRequest;

class CountryRequest extends ResourceRequest
{
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
        ];
    }
}
