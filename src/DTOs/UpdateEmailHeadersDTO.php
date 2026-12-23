<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\Strings;
use \SDKRuntime\Models\DTO;

final class UpdateEmailHeadersDTO extends DTO
{
    public Strings $ccEmails;

    public string $fromEmail;

    public string $fromName;

    public string $preheader;

    public string $replyEmail;

    public string $subject;
}
