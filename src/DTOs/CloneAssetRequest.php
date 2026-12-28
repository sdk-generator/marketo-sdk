<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CloneAssetRequest extends DTO
{
    #[Required]
    public string $assetId;

    #[Required]
    public CloneNewAsset $newAsset;
}
