<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\FormResponseReasons;
use \MarketoSDK\Enums\FormResponseStatus;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class FormResponse extends DTO
{
    #[Required, Format('int32')]
    public int $id;

    public FormResponseReasons $reasons;

    #[Required]
    public FormResponseStatus $status;
}
