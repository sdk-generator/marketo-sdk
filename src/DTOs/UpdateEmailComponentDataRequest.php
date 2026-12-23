<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class UpdateEmailComponentDataRequest extends DTO
{
    public EmailHeaderField $fromEmail;

    public EmailHeaderField $fromName;

    public EmailHeaderField $replyTO;

    public EmailHeaderField $subject;
}
