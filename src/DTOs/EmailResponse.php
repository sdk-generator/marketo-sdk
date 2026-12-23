<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\EmailResponseCcFields;
use \MarketoSDK\Enums\EmailResponseVersion;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class EmailResponse extends DTO
{
    #[Required]
    public bool $autoCopyToText;

    public EmailResponseCcFields $ccFields;

    public string $createdAt;

    public string $description;

    #[Required]
    public Folder $folder;

    #[Required]
    public EmailHeaderField $fromEmail;

    #[Required]
    public EmailHeaderField $fromName;

    public int $id;

    public string $name;

    #[Required]
    public bool $operational;

    #[Required]
    public string $preHeader;

    #[Required]
    public bool $publishToMSI;

    #[Required]
    public EmailHeaderField $replyEmail;

    #[Required]
    public string $status;

    #[Required]
    public EmailHeaderField $subject;

    #[Required, Format('int32')]
    public int $template;

    #[Required]
    public bool $textOnly;

    public string $updatedAt;

    public string $url;

    #[Format('int32')]
    public EmailResponseVersion $version;

    #[Required]
    public bool $webView;

    public string $workspace;
}
