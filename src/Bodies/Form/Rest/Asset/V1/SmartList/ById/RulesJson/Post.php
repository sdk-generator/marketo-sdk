<?php

declare(strict_types=1);

namespace MarketoSDK\Bodies\Form\Rest\Asset\V1\SmartList\ById\RulesJson;

final class Post extends \SDKGenerator\Runtime\FormBody
{
    public const array REQUIRED_FIELDS = [
        'index',
        'ruleId',
    ];

    protected const array VALIDATION = [
        'index' => [
            'format' => 'int32',
        ],
    ];

    /**
     * 1-based position to insert the rule
     * Format: int32
     */
    public int $index {
        set {
            $this->assigning('index', $value);
            $this->index = $value;
        }
    }
    /**
     * Set true to negate the rule. Default false
     */
    public bool $negative;
    /**
     * JSON representation of the rule type, with members 'id' and 'type' which may be 'activity' or 'attribute', for example {"id":11,"type":"activity"}. Rule types are returned by Get Smart List Rules
     */
    public string $ruleId;
    /**
     * Set true for a trigger rule. Default false
     */
    public bool $trigger;
}
