<?php
declare(strict_types=1);

namespace MarketoSDK\Collections;

use \MarketoSDK\DTOs\InputLead;
use \TypedArray\TypedCollection;

final class TriggerCampaignDataLeads extends TypedCollection
{
    protected InputLead $type;
}
