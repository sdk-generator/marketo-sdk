<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\Strings;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class EmailHeadersDTO extends DTO
{
    public Strings $ccEmails;

    public string $fromEmail;

    public string $fromName;

    public string $preheader;

    public string $replyEmail;

    #[Required]
    public string $subject;
}
