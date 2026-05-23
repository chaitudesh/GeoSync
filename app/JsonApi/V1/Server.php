<?php

namespace App\JsonApi\V1;

use App\JsonApi\V1\Cities\CitySchema;
use App\JsonApi\V1\Countries\CountrySchema;
use App\JsonApi\V1\States\StateSchema;
use LaravelJsonApi\Core\Server\Server as BaseServer;

class Server extends BaseServer
{
    protected string $baseUri = '/api/v1';

    protected function allSchemas(): array
    {
        return [
            CountrySchema::class,
            StateSchema::class,
            CitySchema::class,
        ];
    }
}
