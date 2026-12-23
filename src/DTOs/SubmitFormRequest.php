<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\SubmitFormRequestInput;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class SubmitFormRequest extends DTO
{
    #[Required, Format('int32')]
    public int $formId;

    #[Required]
    public SubmitFormRequestInput $input;

    #[Format('int32')]
    public int $programId;
}
