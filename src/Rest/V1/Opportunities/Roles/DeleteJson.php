<?php

declare(strict_types=1);

namespace MarketoSDK\Rest\V1\Opportunities\Roles;

final class DeleteJson extends \MarketoSDK\MarketoEngageRESTAPISDK
{
    /** POST /rest/v1/opportunities/roles/delete.json [operationId: deleteOpportunityRolesUsingPOST] */
    /**
     * Delete Opportunity Roles
     *
     * Deletes a list of opportunities from the target instance. Required Permissions: Read-Write Named Opportunity
     */
    public static function post(\MarketoSDK\DTOs\Delete\CustomObject\Request|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value): \MarketoSDK\DTOs\ResponseOf\CustomObject
    {
        return self::client()->resource(\MarketoSDK\Resources\Rest\V1\Opportunities\Roles\DeleteJson::class)->post($body);
    }
}
