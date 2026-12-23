<?php
declare(strict_types=1);

namespace MarketoSDK\Path;

use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Request\UriParams;

final class ChoiceIdIdStepIdPath extends UriParams
{
    #[Required, Format('int32')]
    public int $choiceId;

    #[Required, Format('int32')]
    public int $id;

    #[Required, Format('int32')]
    public int $stepId;
}
