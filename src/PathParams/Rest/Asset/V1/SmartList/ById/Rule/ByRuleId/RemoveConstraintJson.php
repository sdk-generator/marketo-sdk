<?php

declare(strict_types=1);

namespace MarketoSDK\PathParams\Rest\Asset\V1\SmartList\ById\Rule\ByRuleId;

final class RemoveConstraintJson extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'id',
        'ruleId',
    ];

    public int $id;
    public int $ruleId;

    public function __construct(int $id, int $ruleId)
    {
        $this->id = $id;
        $this->ruleId = $ruleId;
        $this->validateLevel('request');
    }
}
