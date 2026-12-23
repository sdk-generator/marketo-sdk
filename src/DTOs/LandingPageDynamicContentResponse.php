<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\LandingPageDynamicContentResponseContent;
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class LandingPageDynamicContentResponse extends DTO
{
    public LandingPageDynamicContentResponseContent $content;

    public string $createdAt;

    #[Format('int32')]
    public int $id;

    #[Format('int32')]
    public int $segmentation;

    public string $updatedAt;
}
