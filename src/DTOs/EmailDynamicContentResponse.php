<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\EmailDynamicContentResponseContent;
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class EmailDynamicContentResponse extends DTO
{
    public EmailDynamicContentResponseContent $content;

    public string $createdAt;

    #[Format('int32')]
    public int $id;

    #[Format('int32')]
    public int $segmentation;

    public string $updatedAt;
}
