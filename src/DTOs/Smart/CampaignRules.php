<?php

declare(strict_types=1);

namespace MarketoSDK\DTOs\Smart;

final class CampaignRules extends \SDKGenerator\Runtime\DTO
{
    /**
     * Filter rule types
     */
    public \MarketoSDK\Collections\Smart\CampaignRuleTypeArray $filters;
    /**
     * Predictive filter rule types. Present when predictive attributes are available
     */
    public \stdClass $predictiveFilters;
    /**
     * Trigger rule types
     */
    public \MarketoSDK\Collections\Smart\CampaignRuleTypeArray $triggers;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'filters' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->filters = new \MarketoSDK\Collections\Smart\CampaignRuleTypeArray(\SDKGenerator\Runtime\Hydrator::models($value, \MarketoSDK\DTOs\Smart\CampaignRuleType::class)) : parent::assignMember($name, $value),
            'triggers' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->triggers = new \MarketoSDK\Collections\Smart\CampaignRuleTypeArray(\SDKGenerator\Runtime\Hydrator::models($value, \MarketoSDK\DTOs\Smart\CampaignRuleType::class)) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
