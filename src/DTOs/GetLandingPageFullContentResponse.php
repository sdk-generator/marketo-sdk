<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class GetLandingPageFullContentResponse extends DTO
{
    #[Required]
    public string $content;

    #[Required, Format('int32')]
    public int $id;
}
