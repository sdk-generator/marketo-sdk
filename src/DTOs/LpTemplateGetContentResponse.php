<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Enums\{LpTemplateGetContentResponseStatus, LpTemplateGetContentResponseTemplateType};
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class LpTemplateGetContentResponse extends DTO
{
    #[Required]
    public string $content;

    #[Required]
    public bool $enableMunchkin;

    #[Required, Format('int32')]
    public int $id;

    #[Required]
    public LpTemplateGetContentResponseStatus $status;

    #[Required]
    public LpTemplateGetContentResponseTemplateType $templateType;
}
