<?php

declare(strict_types=1);

namespace MarketoSDK\Resources\Identity\Oauth;

final class Token extends \MarketoSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/identity/oauth/token',
        'responseType' => '\\MarketoSDK\\DTOs\\ResponseOf\\Identity',
    ];

    /**
     * Identity
     *
     * Retrieve an access token from Marketo Engage. Calls to this endpoint are not counted towards API call limit.
     *
     */
    public function get(?\MarketoSDK\Params\Query\Identity\Oauth\Token\Get $query = null): \MarketoSDK\DTOs\ResponseOf\Identity
    {
        if ($query === null) {
            throw new \InvalidArgumentException('Required query parameters are absent.');
        }
        /** @var \MarketoSDK\DTOs\ResponseOf\Identity $result */
        $result = $this->executeInputs(self::operation(self::GET), query: $query);
        return $result;
    }

    private const array POST = [
        'method' => 'POST',
        'path' => '/identity/oauth/token',
        'responseType' => '\\MarketoSDK\\DTOs\\ResponseOf\\Identity',
    ];

    /**
     * Identity
     *
     * Retrieve an access token from Marketo. Calls to this endpoint are not counted towards API call limit.
     *
     */
    public function post(?\MarketoSDK\Params\Query\Identity\Oauth\Token\Post $query = null): \MarketoSDK\DTOs\ResponseOf\Identity
    {
        if ($query === null) {
            throw new \InvalidArgumentException('Required query parameters are absent.');
        }
        /** @var \MarketoSDK\DTOs\ResponseOf\Identity $result */
        $result = $this->executeInputs(self::operation(self::POST), query: $query);
        return $result;
    }
}
