<?php

declare(strict_types=1);

namespace MarketoSDK\DTOs\Update\ThankYouPage;

final class Request extends \SDKGenerator\Runtime\DTO
{
    /**
     * JSON array of followup rules
     */
    public \MarketoSDK\Collections\ThankYouPageRequestArray $thankyou;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'thankyou' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->thankyou = new \MarketoSDK\Collections\ThankYouPageRequestArray(\SDKGenerator\Runtime\Hydrator::models($value, \MarketoSDK\DTOs\ThankYouPageRequest::class)) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
