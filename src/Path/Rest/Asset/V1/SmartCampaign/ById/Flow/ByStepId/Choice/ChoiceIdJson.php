<?php
declare(strict_types=1);

namespace MarketoSDK\Path\Rest\Asset\V1\SmartCampaign\ById\Flow\ByStepId\Choice;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Request\UriParams;

final class ChoiceIdJson extends UriParams
{
    #[Format('int32')]
    public int $choiceId;

    #[Format('int32')]
    public int $id;

    #[Format('int32')]
    public int $stepId;
}
