<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\{
    ObjectMetaDataFields, ObjectMetaDataRelationships, ObjectMetaDataSearchableFields, Strings
};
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
    public ObjectMetaDataFields $fields;

    #[Required]
    public string $idField;

    #[Required]
    public string $pluralName;

    #[Required]
    public ObjectMetaDataRelationships $relationships;

    #[Required]
    public ObjectMetaDataSearchableFields $searchableFields;

    public ObjectMetaDataState $state;

    #[Required]
    public string $updatedAt;

    #[Required]
    public ObjectMetaDataVersion $version;
}
