<?php

declare(strict_types=1);

namespace MarketoSDK\DTOs\ResponseOf;

final class SmartCampaignResponseWithFlow extends \SDKGenerator\Runtime\DTO
{
    public \MarketoSDK\Collections\ErrorArray $errors;
    public string $requestId;
    public \MarketoSDK\Collections\Smart\CampaignResponseWithFlowArray $result;
    public bool $success;
    public \TypedArray\StringArray $warnings;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'errors' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->errors = new \MarketoSDK\Collections\ErrorArray(\SDKGenerator\Runtime\Hydrator::models($value, \MarketoSDK\DTOs\Error::class)) : parent::assignMember($name, $value),
            'requestId' => is_string($value) ? $this->requestId = $value : parent::assignMember($name, $value),
            'result' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->result = new \MarketoSDK\Collections\Smart\CampaignResponseWithFlowArray(\SDKGenerator\Runtime\Hydrator::models($value, \MarketoSDK\DTOs\Smart\CampaignResponseWithFlow::class)) : parent::assignMember($name, $value),
            'success' => is_bool($value) ? $this->success = $value : parent::assignMember($name, $value),
            'warnings' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->warnings = $list : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
