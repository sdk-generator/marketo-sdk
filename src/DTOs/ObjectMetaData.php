<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{ObjectFieldArray, ObjectRelationArray, Strings};
use \MarketoSDK\Collections\ObjectMetaData\SearchableFields;
use \MarketoSDK\Enums\{ObjectMetaDataState, ObjectMetaDataVersion};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ObjectMetaData extends DTO
{
    #[Required]
    public string $apiName;

    #[Required]
    public string $createdAt;

    #[Required]
    public Strings $dedupeFields;

    #[Required]
    public string $description;

    #[Required]
    public string $displayName;

    #[Required]
    public ObjectFieldArray $fields;

    #[Required]
    public string $idField;

    #[Required]
    public string $pluralName;

    #[Required]
    public ObjectRelationArray $relationships;

    #[Required]
    public SearchableFields $searchableFields;

    public ObjectMetaDataState $state;

    #[Required]
    public string $updatedAt;

    #[Required]
    public ObjectMetaDataVersion $version;
}
