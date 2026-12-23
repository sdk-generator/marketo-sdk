<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Enums\GetEmailFullContentResponseStatus;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class GetEmailFullContentResponse extends DTO
{
    #[Required]
    public string $content;

    #[Required, Format('int32')]
    public int $id;

    #[Required]
    public GetEmailFullContentResponseStatus $status;
}
