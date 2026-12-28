<?php
declare(strict_types=1);

namespace MarketoSDK\Enums;

enum SyncLeadRequestAction: string
{
    case CreateDuplicate = 'createDuplicate';
    case CreateOnly = 'createOnly';
    case CreateOrUpdate = 'createOrUpdate';
    case UpdateOnly = 'updateOnly';
}
