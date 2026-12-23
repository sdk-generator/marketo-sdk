<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class CreateEmailRequest extends DTO
{
    public bool $autoCopyToText;

    public string $description;

    #[Required]
    public Folder $folder;

    #[Required]
    public string $fromEmail;

    #[Required]
    public string $fromName;

    #[Required]
    public string $name;

    public bool $operational;

    #[Required]
    public string $replyEmail;

    #[Required]
    public string $subject;

    #[Required, Format('int32')]
    public int $template;

    public bool $textOnly;
}
