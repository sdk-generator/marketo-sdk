<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Pattern};
use \SDKRuntime\Models\DTO;

final class UpdateUserAttributesRequest extends DTO
{
    public bool $apiOnly;

    #[Pattern('^("?)(?:[^"])(?:[-\\w.!#$%&\\\'*+\\/=?^_`{|}~])*\\1@(\\w[-\\w]{0,62}\\.)+[A-Za-z]{2,63}$'), Length(min: 1, max: 2147483647)]
    public string $emailAddress;

    public string $expiresAt;

    public string $firstName;

    public string $lastName;
}
