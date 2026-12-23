<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\Strings;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class ObjectDependentAsset extends DTO
{
    #[Required, Format('int32')]
    public int $assetId;

    #[Required]
    public string $assetName;

    #[Required]
    public string $assetType;

    public Strings $usedFields;
}
