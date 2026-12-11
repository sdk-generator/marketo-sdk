<?php

declare(strict_types=1);

namespace MarketoSDK\DTOs\Export;

final class ActivityFilter extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'createdAt',
    ];

    protected const array VALIDATION = [
        'activityTypeIds' => [
            'items' => [
                'type' => 'int',
                'rules' => [
                    'format' => 'int32',
                ],
            ],
        ],
        'primaryAttributeValueIds' => [
            'items' => [
                'type' => 'int',
                'rules' => [
                    'format' => 'int32',
                ],
            ],
        ],
    ];

    /**
     * List of activity type ids to filter on
     */
    public \TypedArray\IntegerArray $activityTypeIds {
        set {
            $this->assigning('activityTypeIds', $value);
            $this->activityTypeIds = $value;
        }
    }
    /**
     * Date range to filter new activities on
     */
    public \MarketoSDK\DTOs\DateRange $createdAt;
    /**
     * List of primary attribute ids to filter on
     */
    public \TypedArray\IntegerArray $primaryAttributeValueIds {
        set {
            $this->assigning('primaryAttributeValueIds', $value);
            $this->primaryAttributeValueIds = $value;
        }
    }
    /**
     * List of primary attribute values to filter on
     */
    public \TypedArray\StringArray $primaryAttributeValues;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'activityTypeIds' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\IntegerArray::class, 'int')) !== null ? $this->activityTypeIds = $list : parent::assignMember($name, $value),
            'createdAt' => $value instanceof \stdClass ? $this->createdAt = new \MarketoSDK\DTOs\DateRange($value) : parent::assignMember($name, $value),
            'primaryAttributeValueIds' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\IntegerArray::class, 'int')) !== null ? $this->primaryAttributeValueIds = $list : parent::assignMember($name, $value),
            'primaryAttributeValues' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->primaryAttributeValues = $list : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
