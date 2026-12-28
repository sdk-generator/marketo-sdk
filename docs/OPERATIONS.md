# Marketo SDK for PHP: operations

[All 381 operations](#operation-index) are available under `MarketoSDK\Api`. Each link opens the generated method, including the argument types and return type. See the [quick start](../README.md#quick-start) to configure a connector.

## Authentication

The saved contract omits the authorization scheme for `GET /bulk/v1/activities/export.json`. The generated method explicitly disables default credentials. The [quick start](../examples/quickstart.php) uses a simulated response. Verify the authentication requirement for each operation before connecting a live account.

## DTO imports

Named DTOs follow the schema hierarchy. Inline DTOs follow the route and HTTP verb. See [`Post`](../src/DTOs/Rest/Asset/V1/SmartList/ById/FilterLogicJson/Post.php) in this SDK.

```php
use \MarketoSDK\DTOs\Rest\Asset\V1\SmartList\ById\FilterLogicJson\Post;
```

## Enum example

For [`Post`](../src/DTOs/Rest/Asset/V1/SmartList/ById/FilterLogicJson/Post.php), check that `matchType` is set before comparing it with [`PostMatchType`](../src/Enums/Rest/Asset/V1/SmartList/ById/FilterLogicJson/PostMatchType.php). This example uses the wire value `all`.

```php
use \MarketoSDK\Enums\Rest\Asset\V1\SmartList\ById\FilterLogicJson\PostMatchType;

$matches = isset($record->matchType) && $record->matchType === PostMatchType::All;
```

## Operation index

| Operation | HTTP | Path | Method under `MarketoSDK\Api` |
| --- | --- | --- | --- |
| Get Export Activity Jobs | GET | `/bulk/v1/activities/export.json` | [`Bulk\V1\Activities\ExportJsonApi::get()`](../src/Api/Bulk/V1/Activities/ExportJsonApi.php#L15) |
| Create Export Activity Job | POST | `/bulk/v1/activities/export/create.json` | [`Bulk\V1\Activities\Export\CreateJsonApi::post()`](../src/Api/Bulk/V1/Activities/Export/CreateJsonApi.php#L14) |
| Cancel Export Activity Job | POST | `/bulk/v1/activities/export/{exportId}/cancel.json` | [`Bulk\V1\Activities\Export\ByExportId\CancelJsonApi::postByExportId()`](../src/Api/Bulk/V1/Activities/Export/ByExportId/CancelJsonApi.php#L15) |
| Enqueue Export Activity Job | POST | `/bulk/v1/activities/export/{exportId}/enqueue.json` | [`Bulk\V1\Activities\Export\ByExportId\EnqueueJsonApi::postByExportId()`](../src/Api/Bulk/V1/Activities/Export/ByExportId/EnqueueJsonApi.php#L15) |
| Get Export Activity File | GET | `/bulk/v1/activities/export/{exportId}/file.json` | [`Bulk\V1\Activities\Export\ByExportId\FileJsonApi::getByExportId()`](../src/Api/Bulk/V1/Activities/Export/ByExportId/FileJsonApi.php#L16) |
| Get Export Activity Job Status | GET | `/bulk/v1/activities/export/{exportId}/status.json` | [`Bulk\V1\Activities\Export\ByExportId\StatusJsonApi::getByExportId()`](../src/Api/Bulk/V1/Activities/Export/ByExportId/StatusJsonApi.php#L15) |
| Get Export Custom Object Jobs | GET | `/bulk/v1/customobjects/{apiName}/export.json` | [`Bulk\V1\Customobjects\ByApiName\ExportJsonApi::getByApiName()`](../src/Api/Bulk/V1/Customobjects/ByApiName/ExportJsonApi.php#L16) |
| Create Export Custom Object Job | POST | `/bulk/v1/customobjects/{apiName}/export/create.json` | [`Bulk\V1\Customobjects\ByApiName\Export\CreateJsonApi::postByApiName()`](../src/Api/Bulk/V1/Customobjects/ByApiName/Export/CreateJsonApi.php#L15) |
| Cancel Export Custom Object Job | POST | `/bulk/v1/customobjects/{apiName}/export/{exportId}/cancel.json` | [`Bulk\V1\Customobjects\ByApiName\Export\ByExportId\CancelJsonApi::postByApiNameAndExportId()`](../src/Api/Bulk/V1/Customobjects/ByApiName/Export/ByExportId/CancelJsonApi.php#L15) |
| Enqueue Export Custom Object Job | POST | `/bulk/v1/customobjects/{apiName}/export/{exportId}/enqueue.json` | [`Bulk\V1\Customobjects\ByApiName\Export\ByExportId\EnqueueJsonApi::postByApiNameAndExportId()`](../src/Api/Bulk/V1/Customobjects/ByApiName/Export/ByExportId/EnqueueJsonApi.php#L15) |
| Get Export Custom Object File | GET | `/bulk/v1/customobjects/{apiName}/export/{exportId}/file.json` | [`Bulk\V1\Customobjects\ByApiName\Export\ByExportId\FileJsonApi::getByApiNameAndExportId()`](../src/Api/Bulk/V1/Customobjects/ByApiName/Export/ByExportId/FileJsonApi.php#L16) |
| Get Export Custom Object Job Status | GET | `/bulk/v1/customobjects/{apiName}/export/{exportId}/status.json` | [`Bulk\V1\Customobjects\ByApiName\Export\ByExportId\StatusJsonApi::getByApiNameAndExportId()`](../src/Api/Bulk/V1/Customobjects/ByApiName/Export/ByExportId/StatusJsonApi.php#L15) |
| Import Custom Objects | POST | `/bulk/v1/customobjects/{apiName}/import.json` | [`Bulk\V1\Customobjects\ByApiName\ImportJsonApi::postByApiName()`](../src/Api/Bulk/V1/Customobjects/ByApiName/ImportJsonApi.php#L17) |
| Get Import Custom Object Failures | GET | `/bulk/v1/customobjects/{apiName}/import/{batchId}/failures.json` | [`Bulk\V1\Customobjects\ByApiName\Import\ByBatchId\FailuresJsonApi::getByApiNameAndBatchId()`](../src/Api/Bulk/V1/Customobjects/ByApiName/Import/ByBatchId/FailuresJsonApi.php#L15) |
| Get Import Custom Object Status | GET | `/bulk/v1/customobjects/{apiName}/import/{batchId}/status.json` | [`Bulk\V1\Customobjects\ByApiName\Import\ByBatchId\StatusJsonApi::getByApiNameAndBatchId()`](../src/Api/Bulk/V1/Customobjects/ByApiName/Import/ByBatchId/StatusJsonApi.php#L15) |
| Get Import Custom Object Warnings | GET | `/bulk/v1/customobjects/{apiName}/import/{batchId}/warnings.json` | [`Bulk\V1\Customobjects\ByApiName\Import\ByBatchId\WarningsJsonApi::getByApiNameAndBatchId()`](../src/Api/Bulk/V1/Customobjects/ByApiName/Import/ByBatchId/WarningsJsonApi.php#L15) |
| Import Leads | POST | `/bulk/v1/leads.json` | [`Bulk\V1\LeadsJsonApi::post()`](../src/Api/Bulk/V1/LeadsJsonApi.php#L16) |
| Get Import Lead Status | GET | `/bulk/v1/leads/batch/{batchId}.json` | [`Bulk\V1\Leads\Batch\BatchIdJsonApi::get()`](../src/Api/Bulk/V1/Leads/Batch/BatchIdJsonApi.php#L15) |
| Get Import Lead Failures | GET | `/bulk/v1/leads/batch/{batchId}/failures.json` | [`Bulk\V1\Leads\Batch\ByBatchId\FailuresJsonApi::getByBatchId()`](../src/Api/Bulk/V1/Leads/Batch/ByBatchId/FailuresJsonApi.php#L15) |
| Get Import Lead Warnings | GET | `/bulk/v1/leads/batch/{batchId}/warnings.json` | [`Bulk\V1\Leads\Batch\ByBatchId\WarningsJsonApi::getByBatchId()`](../src/Api/Bulk/V1/Leads/Batch/ByBatchId/WarningsJsonApi.php#L15) |
| Get Export Lead Jobs | GET | `/bulk/v1/leads/export.json` | [`Bulk\V1\Leads\ExportJsonApi::get()`](../src/Api/Bulk/V1/Leads/ExportJsonApi.php#L15) |
| Create Export Lead Job | POST | `/bulk/v1/leads/export/create.json` | [`Bulk\V1\Leads\Export\CreateJsonApi::post()`](../src/Api/Bulk/V1/Leads/Export/CreateJsonApi.php#L14) |
| Cancel Export Lead Job | POST | `/bulk/v1/leads/export/{exportId}/cancel.json` | [`Bulk\V1\Leads\Export\ByExportId\CancelJsonApi::postByExportId()`](../src/Api/Bulk/V1/Leads/Export/ByExportId/CancelJsonApi.php#L15) |
| Enqueue Export Lead Job | POST | `/bulk/v1/leads/export/{exportId}/enqueue.json` | [`Bulk\V1\Leads\Export\ByExportId\EnqueueJsonApi::postByExportId()`](../src/Api/Bulk/V1/Leads/Export/ByExportId/EnqueueJsonApi.php#L15) |
| Get Export Lead File | GET | `/bulk/v1/leads/export/{exportId}/file.json` | [`Bulk\V1\Leads\Export\ByExportId\FileJsonApi::getByExportId()`](../src/Api/Bulk/V1/Leads/Export/ByExportId/FileJsonApi.php#L16) |
| Get Export Lead Job Status | GET | `/bulk/v1/leads/export/{exportId}/status.json` | [`Bulk\V1\Leads\Export\ByExportId\StatusJsonApi::getByExportId()`](../src/Api/Bulk/V1/Leads/Export/ByExportId/StatusJsonApi.php#L15) |
| Get Export Program Member Jobs | GET | `/bulk/v1/program/members/export.json` | [`Bulk\V1\Program\Members\ExportJsonApi::get()`](../src/Api/Bulk/V1/Program/Members/ExportJsonApi.php#L15) |
| Create Export Program Member Job | POST | `/bulk/v1/program/members/export/create.json` | [`Bulk\V1\Program\Members\Export\CreateJsonApi::post()`](../src/Api/Bulk/V1/Program/Members/Export/CreateJsonApi.php#L14) |
| Cancel Export Program Member Job | POST | `/bulk/v1/program/members/export/{exportId}/cancel.json` | [`Bulk\V1\Program\Members\Export\ByExportId\CancelJsonApi::postByExportId()`](../src/Api/Bulk/V1/Program/Members/Export/ByExportId/CancelJsonApi.php#L15) |
| Enqueue Export Program Member Job | POST | `/bulk/v1/program/members/export/{exportId}/enqueue.json` | [`Bulk\V1\Program\Members\Export\ByExportId\EnqueueJsonApi::postByExportId()`](../src/Api/Bulk/V1/Program/Members/Export/ByExportId/EnqueueJsonApi.php#L15) |
| Get Export Program Member File | GET | `/bulk/v1/program/members/export/{exportId}/file.json` | [`Bulk\V1\Program\Members\Export\ByExportId\FileJsonApi::getByExportId()`](../src/Api/Bulk/V1/Program/Members/Export/ByExportId/FileJsonApi.php#L16) |
| Get Export Program Member Job Status | GET | `/bulk/v1/program/members/export/{exportId}/status.json` | [`Bulk\V1\Program\Members\Export\ByExportId\StatusJsonApi::getByExportId()`](../src/Api/Bulk/V1/Program/Members/Export/ByExportId/StatusJsonApi.php#L15) |
| Get Import Program Member Failures | GET | `/bulk/v1/program/members/import/{batchId}/failures.json` | [`Bulk\V1\Program\Members\Import\ByBatchId\FailuresJsonApi::getByBatchId()`](../src/Api/Bulk/V1/Program/Members/Import/ByBatchId/FailuresJsonApi.php#L15) |
| Get Import Program Member Status | GET | `/bulk/v1/program/members/import/{batchId}/status.json` | [`Bulk\V1\Program\Members\Import\ByBatchId\StatusJsonApi::getByBatchId()`](../src/Api/Bulk/V1/Program/Members/Import/ByBatchId/StatusJsonApi.php#L15) |
| Get Import Program Member Warnings | GET | `/bulk/v1/program/members/import/{batchId}/warnings.json` | [`Bulk\V1\Program\Members\Import\ByBatchId\WarningsJsonApi::getByBatchId()`](../src/Api/Bulk/V1/Program/Members/Import/ByBatchId/WarningsJsonApi.php#L15) |
| Import Program Members | POST | `/bulk/v1/program/{programId}/members/import.json` | [`Bulk\V1\Program\ByProgramId\Members\ImportJsonApi::postByProgramId()`](../src/Api/Bulk/V1/Program/ByProgramId/Members/ImportJsonApi.php#L17) |
| Identity | GET | `/identity/oauth/token` | [`Identity\Oauth\TokenApi::get()`](../src/Api/Identity/Oauth/TokenApi.php#L15) |
| Identity | POST | `/identity/oauth/token` | [`Identity\Oauth\TokenApi::post()`](../src/Api/Identity/Oauth/TokenApi.php#L29) |
| Get Channel by Name | GET | `/rest/asset/v1/channel/byName.json` | [`Rest\Asset\V1\Channel\ByNameJsonApi::get()`](../src/Api/Rest/Asset/V1/Channel/ByNameJsonApi.php#L15) |
| Get Channels | GET | `/rest/asset/v1/channels.json` | [`Rest\Asset\V1\ChannelsJsonApi::get()`](../src/Api/Rest/Asset/V1/ChannelsJsonApi.php#L15) |
| Get Email by Name | GET | `/rest/asset/v1/email/byName.json` | [`Rest\Asset\V1\Email\ByNameJsonApi::get()`](../src/Api/Rest/Asset/V1/Email/ByNameJsonApi.php#L15) |
| Get Email CC Fields | GET | `/rest/asset/v1/email/ccFields.json` | [`Rest\Asset\V1\Email\CcFieldsJsonApi::get()`](../src/Api/Rest/Asset/V1/Email/CcFieldsJsonApi.php#L14) |
| Get Email By Id | GET | `/rest/asset/v1/email/{id}.json` | [`Rest\Asset\V1\Email\IdJsonApi::get()`](../src/Api/Rest/Asset/V1/Email/IdJsonApi.php#L16) |
| Update Email Metadata | POST | `/rest/asset/v1/email/{id}.json` | [`Rest\Asset\V1\Email\IdJsonApi::post()`](../src/Api/Rest/Asset/V1/Email/IdJsonApi.php#L32) |
| Approve Email Draft | POST | `/rest/asset/v1/email/{id}/approveDraft.json` | [`Rest\Asset\V1\Email\ById\ApproveDraftJsonApi::postById()`](../src/Api/Rest/Asset/V1/Email/ById/ApproveDraftJsonApi.php#L15) |
| Clone Email | POST | `/rest/asset/v1/email/{id}/clone.json` | [`Rest\Asset\V1\Email\ById\CloneJsonApi::postById()`](../src/Api/Rest/Asset/V1/Email/ById/CloneJsonApi.php#L15) |
| Get Email Content | GET | `/rest/asset/v1/email/{id}/content.json` | [`Rest\Asset\V1\Email\ById\ContentJsonApi::getById()`](../src/Api/Rest/Asset/V1/Email/ById/ContentJsonApi.php#L16) |
| Update Email Content | POST | `/rest/asset/v1/email/{id}/content.json` | [`Rest\Asset\V1\Email\ById\ContentJsonApi::postById()`](../src/Api/Rest/Asset/V1/Email/ById/ContentJsonApi.php#L32) |
| Rearrange Email Modules | POST | `/rest/asset/v1/email/{id}/content/rearrange.json` | [`Rest\Asset\V1\Email\ById\Content\RearrangeJsonApi::postById()`](../src/Api/Rest/Asset/V1/Email/ById/Content/RearrangeJsonApi.php#L15) |
| Update Email Content Section | POST | `/rest/asset/v1/email/{id}/content/{htmlId}.json` | [`Rest\Asset\V1\Email\ById\Content\HtmlIdJsonApi::postById()`](../src/Api/Rest/Asset/V1/Email/ById/Content/HtmlIdJsonApi.php#L15) |
| Add Email Module | POST | `/rest/asset/v1/email/{id}/content/{moduleId}/add.json` | [`Rest\Asset\V1\Email\ById\Content\ByModuleId\AddJsonApi::postByIdAndModuleId()`](../src/Api/Rest/Asset/V1/Email/ById/Content/ByModuleId/AddJsonApi.php#L16) |
| Delete Module | POST | `/rest/asset/v1/email/{id}/content/{moduleId}/delete.json` | [`Rest\Asset\V1\Email\ById\Content\ByModuleId\DeleteJsonApi::postByIdAndModuleId()`](../src/Api/Rest/Asset/V1/Email/ById/Content/ByModuleId/DeleteJsonApi.php#L15) |
| Duplicate Email Module | POST | `/rest/asset/v1/email/{id}/content/{moduleId}/duplicate.json` | [`Rest\Asset\V1\Email\ById\Content\ByModuleId\DuplicateJsonApi::postByIdAndModuleId()`](../src/Api/Rest/Asset/V1/Email/ById/Content/ByModuleId/DuplicateJsonApi.php#L16) |
| Rename Email Module | POST | `/rest/asset/v1/email/{id}/content/{moduleId}/rename.json` | [`Rest\Asset\V1\Email\ById\Content\ByModuleId\RenameJsonApi::postByIdAndModuleId()`](../src/Api/Rest/Asset/V1/Email/ById/Content/ByModuleId/RenameJsonApi.php#L16) |
| Delete Email | POST | `/rest/asset/v1/email/{id}/delete.json` | [`Rest\Asset\V1\Email\ById\DeleteJsonApi::postById()`](../src/Api/Rest/Asset/V1/Email/ById/DeleteJsonApi.php#L15) |
| Discard Email Draft | POST | `/rest/asset/v1/email/{id}/discardDraft.json` | [`Rest\Asset\V1\Email\ById\DiscardDraftJsonApi::postById()`](../src/Api/Rest/Asset/V1/Email/ById/DiscardDraftJsonApi.php#L15) |
| Get Email Dynamic Content | GET | `/rest/asset/v1/email/{id}/dynamicContent/{contentId}.json` | [`Rest\Asset\V1\Email\ById\DynamicContent\ContentIdJsonApi::getById()`](../src/Api/Rest/Asset/V1/Email/ById/DynamicContent/ContentIdJsonApi.php#L16) |
| Update Email Dynamic Content Section | POST | `/rest/asset/v1/email/{id}/dynamicContent/{contentId}.json` | [`Rest\Asset\V1\Email\ById\DynamicContent\ContentIdJsonApi::postById()`](../src/Api/Rest/Asset/V1/Email/ById/DynamicContent/ContentIdJsonApi.php#L32) |
| Get Email Full Content | GET | `/rest/asset/v1/email/{id}/fullContent.json` | [`Rest\Asset\V1\Email\ById\FullContentJsonApi::getById()`](../src/Api/Rest/Asset/V1/Email/ById/FullContentJsonApi.php#L18) |
| Update Email Full Content | POST | `/rest/asset/v1/email/{id}/fullContent.json` | [`Rest\Asset\V1\Email\ById\FullContentJsonApi::postById()`](../src/Api/Rest/Asset/V1/Email/ById/FullContentJsonApi.php#L34) |
| Send Sample Email | POST | `/rest/asset/v1/email/{id}/sendSample.json` | [`Rest\Asset\V1\Email\ById\SendSampleJsonApi::postById()`](../src/Api/Rest/Asset/V1/Email/ById/SendSampleJsonApi.php#L15) |
| Unapprove Email | POST | `/rest/asset/v1/email/{id}/unapprove.json` | [`Rest\Asset\V1\Email\ById\UnapproveJsonApi::postById()`](../src/Api/Rest/Asset/V1/Email/ById/UnapproveJsonApi.php#L15) |
| Update Email Variable | POST | `/rest/asset/v1/email/{id}/variable/{name}.json` | [`Rest\Asset\V1\Email\ById\Variable\NameJsonApi::postById()`](../src/Api/Rest/Asset/V1/Email/ById/Variable/NameJsonApi.php#L15) |
| Get Email Variables | GET | `/rest/asset/v1/email/{id}/variables.json` | [`Rest\Asset\V1\Email\ById\VariablesJsonApi::getById()`](../src/Api/Rest/Asset/V1/Email/ById/VariablesJsonApi.php#L15) |
| Get Email Template by Name | GET | `/rest/asset/v1/emailTemplate/byName.json` | [`Rest\Asset\V1\EmailTemplate\ByNameJsonApi::get()`](../src/Api/Rest/Asset/V1/EmailTemplate/ByNameJsonApi.php#L15) |
| Get Email Template by Id | GET | `/rest/asset/v1/emailTemplate/{id}.json` | [`Rest\Asset\V1\EmailTemplate\IdJsonApi::get()`](../src/Api/Rest/Asset/V1/EmailTemplate/IdJsonApi.php#L16) |
| Update Email Template Metadata | POST | `/rest/asset/v1/emailTemplate/{id}.json` | [`Rest\Asset\V1\EmailTemplate\IdJsonApi::post()`](../src/Api/Rest/Asset/V1/EmailTemplate/IdJsonApi.php#L32) |
| Approve Email Template Draft | POST | `/rest/asset/v1/emailTemplate/{id}/approveDraft.json` | [`Rest\Asset\V1\EmailTemplate\ById\ApproveDraftJsonApi::postById()`](../src/Api/Rest/Asset/V1/EmailTemplate/ById/ApproveDraftJsonApi.php#L15) |
| Clone Email Template | POST | `/rest/asset/v1/emailTemplate/{id}/clone.json` | [`Rest\Asset\V1\EmailTemplate\ById\CloneJsonApi::postById()`](../src/Api/Rest/Asset/V1/EmailTemplate/ById/CloneJsonApi.php#L15) |
| Get Email Template Content by Id | GET | `/rest/asset/v1/emailTemplate/{id}/content` | [`Rest\Asset\V1\EmailTemplate\ById\ContentApi::getById()`](../src/Api/Rest/Asset/V1/EmailTemplate/ById/ContentApi.php#L16) |
| Update Email Template Content | POST | `/rest/asset/v1/emailTemplate/{id}/content.json` | [`Rest\Asset\V1\EmailTemplate\ById\ContentJsonApi::postById()`](../src/Api/Rest/Asset/V1/EmailTemplate/ById/ContentJsonApi.php#L15) |
| Delete Email Template | POST | `/rest/asset/v1/emailTemplate/{id}/delete.json` | [`Rest\Asset\V1\EmailTemplate\ById\DeleteJsonApi::postById()`](../src/Api/Rest/Asset/V1/EmailTemplate/ById/DeleteJsonApi.php#L15) |
| Discard Email Template Draft | POST | `/rest/asset/v1/emailTemplate/{id}/discardDraft.json` | [`Rest\Asset\V1\EmailTemplate\ById\DiscardDraftJsonApi::postById()`](../src/Api/Rest/Asset/V1/EmailTemplate/ById/DiscardDraftJsonApi.php#L15) |
| Unapprove Email Template Draft | POST | `/rest/asset/v1/emailTemplate/{id}/unapprove.json` | [`Rest\Asset\V1\EmailTemplate\ById\UnapproveJsonApi::postById()`](../src/Api/Rest/Asset/V1/EmailTemplate/ById/UnapproveJsonApi.php#L15) |
| Get Email Templates | GET | `/rest/asset/v1/emailTemplates.json` | [`Rest\Asset\V1\EmailTemplatesJsonApi::get()`](../src/Api/Rest/Asset/V1/EmailTemplatesJsonApi.php#L15) |
| Create Email Template | POST | `/rest/asset/v1/emailTemplates.json` | [`Rest\Asset\V1\EmailTemplatesJsonApi::post()`](../src/Api/Rest/Asset/V1/EmailTemplatesJsonApi.php#L29) |
| Get Email Template Used By | GET | `/rest/asset/v1/emailTemplates/{id}/usedBy.json` | [`Rest\Asset\V1\EmailTemplates\ById\UsedByJsonApi::getById()`](../src/Api/Rest/Asset/V1/EmailTemplates/ById/UsedByJsonApi.php#L16) |
| Get Emails | GET | `/rest/asset/v1/emails.json` | [`Rest\Asset\V1\EmailsJsonApi::get()`](../src/Api/Rest/Asset/V1/EmailsJsonApi.php#L15) |
| Create Email | POST | `/rest/asset/v1/emails.json` | [`Rest\Asset\V1\EmailsJsonApi::post()`](../src/Api/Rest/Asset/V1/EmailsJsonApi.php#L29) |
| Get File by Name | GET | `/rest/asset/v1/file/byName.json` | [`Rest\Asset\V1\File\ByNameJsonApi::get()`](../src/Api/Rest/Asset/V1/File/ByNameJsonApi.php#L15) |
| Get File by Id | GET | `/rest/asset/v1/file/{id}.json` | [`Rest\Asset\V1\File\IdJsonApi::get()`](../src/Api/Rest/Asset/V1/File/IdJsonApi.php#L15) |
| Update File Content | POST | `/rest/asset/v1/file/{id}/content.json` | [`Rest\Asset\V1\File\ById\ContentJsonApi::postById()`](../src/Api/Rest/Asset/V1/File/ById/ContentJsonApi.php#L15) |
| Get Files | GET | `/rest/asset/v1/files.json` | [`Rest\Asset\V1\FilesJsonApi::get()`](../src/Api/Rest/Asset/V1/FilesJsonApi.php#L15) |
| Create File | POST | `/rest/asset/v1/files.json` | [`Rest\Asset\V1\FilesJsonApi::post()`](../src/Api/Rest/Asset/V1/FilesJsonApi.php#L29) |
| Get Folder by Name | GET | `/rest/asset/v1/folder/byName.json` | [`Rest\Asset\V1\Folder\ByNameJsonApi::get()`](../src/Api/Rest/Asset/V1/Folder/ByNameJsonApi.php#L15) |
| Get Folder by Id | GET | `/rest/asset/v1/folder/{id}.json` | [`Rest\Asset\V1\Folder\IdJsonApi::get()`](../src/Api/Rest/Asset/V1/Folder/IdJsonApi.php#L16) |
| Update Folder Metadata | POST | `/rest/asset/v1/folder/{id}.json` | [`Rest\Asset\V1\Folder\IdJsonApi::post()`](../src/Api/Rest/Asset/V1/Folder/IdJsonApi.php#L32) |
| Get Folder Contents | GET | `/rest/asset/v1/folder/{id}/content.json` | [`Rest\Asset\V1\Folder\ById\ContentJsonApi::getById()`](../src/Api/Rest/Asset/V1/Folder/ById/ContentJsonApi.php#L16) |
| Delete Folder | POST | `/rest/asset/v1/folder/{id}/delete.json` | [`Rest\Asset\V1\Folder\ById\DeleteJsonApi::postById()`](../src/Api/Rest/Asset/V1/Folder/ById/DeleteJsonApi.php#L16) |
| Get Tokens by Folder Id | GET | `/rest/asset/v1/folder/{id}/tokens.json` | [`Rest\Asset\V1\Folder\ById\TokensJsonApi::getById()`](../src/Api/Rest/Asset/V1/Folder/ById/TokensJsonApi.php#L16) |
| Create Token | POST | `/rest/asset/v1/folder/{id}/tokens.json` | [`Rest\Asset\V1\Folder\ById\TokensJsonApi::postById()`](../src/Api/Rest/Asset/V1/Folder/ById/TokensJsonApi.php#L32) |
| Delete Token by Name | POST | `/rest/asset/v1/folder/{id}/tokens/delete.json` | [`Rest\Asset\V1\Folder\ById\Tokens\DeleteJsonApi::postById()`](../src/Api/Rest/Asset/V1/Folder/ById/Tokens/DeleteJsonApi.php#L15) |
| Get Folders | GET | `/rest/asset/v1/folders.json` | [`Rest\Asset\V1\FoldersJsonApi::get()`](../src/Api/Rest/Asset/V1/FoldersJsonApi.php#L15) |
| Create Folder | POST | `/rest/asset/v1/folders.json` | [`Rest\Asset\V1\FoldersJsonApi::post()`](../src/Api/Rest/Asset/V1/FoldersJsonApi.php#L29) |
| Get Form by Name | GET | `/rest/asset/v1/form/byName.json` | [`Rest\Asset\V1\Form\ByNameJsonApi::get()`](../src/Api/Rest/Asset/V1/Form/ByNameJsonApi.php#L15) |
| Get Available Form Fields | GET | `/rest/asset/v1/form/fields.json` | [`Rest\Asset\V1\Form\FieldsJsonApi::get()`](../src/Api/Rest/Asset/V1/Form/FieldsJsonApi.php#L15) |
| Get Available Form Program Member Fields | GET | `/rest/asset/v1/form/programMemberFields.json` | [`Rest\Asset\V1\Form\ProgramMemberFieldsJsonApi::get()`](../src/Api/Rest/Asset/V1/Form/ProgramMemberFieldsJsonApi.php#L15) |
| Add Form Field Visibility Rules | POST | `/rest/asset/v1/form/{formId}/field/{fieldId}/visibility.json` | [`Rest\Asset\V1\Form\ByFormId\Field\ByFieldId\VisibilityJsonApi::postByFormIdAndFieldId()`](../src/Api/Rest/Asset/V1/Form/ByFormId/Field/ByFieldId/VisibilityJsonApi.php#L15) |
| Get Form By Id | GET | `/rest/asset/v1/form/{id}.json` | [`Rest\Asset\V1\Form\IdJsonApi::get()`](../src/Api/Rest/Asset/V1/Form/IdJsonApi.php#L16) |
| Update Form Metadata | POST | `/rest/asset/v1/form/{id}.json` | [`Rest\Asset\V1\Form\IdJsonApi::post()`](../src/Api/Rest/Asset/V1/Form/IdJsonApi.php#L32) |
| Approve Form Draft | POST | `/rest/asset/v1/form/{id}/approveDraft.json` | [`Rest\Asset\V1\Form\ById\ApproveDraftJsonApi::postById()`](../src/Api/Rest/Asset/V1/Form/ById/ApproveDraftJsonApi.php#L15) |
| Clone Form | POST | `/rest/asset/v1/form/{id}/clone.json` | [`Rest\Asset\V1\Form\ById\CloneJsonApi::postById()`](../src/Api/Rest/Asset/V1/Form/ById/CloneJsonApi.php#L15) |
| Delete Form | POST | `/rest/asset/v1/form/{id}/delete.json` | [`Rest\Asset\V1\Form\ById\DeleteJsonApi::postById()`](../src/Api/Rest/Asset/V1/Form/ById/DeleteJsonApi.php#L15) |
| Discard Form Draft | POST | `/rest/asset/v1/form/{id}/discardDraft.json` | [`Rest\Asset\V1\Form\ById\DiscardDraftJsonApi::postById()`](../src/Api/Rest/Asset/V1/Form/ById/DiscardDraftJsonApi.php#L15) |
| Update Form Field | POST | `/rest/asset/v1/form/{id}/field/{fieldId}.json` | [`Rest\Asset\V1\Form\ById\Field\FieldIdJsonApi::postById()`](../src/Api/Rest/Asset/V1/Form/ById/Field/FieldIdJsonApi.php#L15) |
| Delete Form Field | POST | `/rest/asset/v1/form/{id}/field/{fieldId}/delete.json` | [`Rest\Asset\V1\Form\ById\Field\ByFieldId\DeleteJsonApi::postByIdAndFieldId()`](../src/Api/Rest/Asset/V1/Form/ById/Field/ByFieldId/DeleteJsonApi.php#L15) |
| Add Fieldset to Form | POST | `/rest/asset/v1/form/{id}/fieldSet.json` | [`Rest\Asset\V1\Form\ById\FieldSetJsonApi::postById()`](../src/Api/Rest/Asset/V1/Form/ById/FieldSetJsonApi.php#L15) |
| Delete Field from Fieldset | POST | `/rest/asset/v1/form/{id}/fieldSet/{fieldSetId}/field/{fieldId}/delete.json` | [`Rest\Asset\V1\Form\ById\FieldSet\ByFieldSetId\Field\ByFieldId\DeleteJsonApi::postByIdAndFieldSetIdAndFieldId()`](../src/Api/Rest/Asset/V1/Form/ById/FieldSet/ByFieldSetId/Field/ByFieldId/DeleteJsonApi.php#L15) |
| Get Fields for Form | GET | `/rest/asset/v1/form/{id}/fields.json` | [`Rest\Asset\V1\Form\ById\FieldsJsonApi::getById()`](../src/Api/Rest/Asset/V1/Form/ById/FieldsJsonApi.php#L16) |
| Add Field to Form | POST | `/rest/asset/v1/form/{id}/fields.json` | [`Rest\Asset\V1\Form\ById\FieldsJsonApi::postById()`](../src/Api/Rest/Asset/V1/Form/ById/FieldsJsonApi.php#L32) |
| Update Field Positions | POST | `/rest/asset/v1/form/{id}/reArrange.json` | [`Rest\Asset\V1\Form\ById\ReArrangeJsonApi::postById()`](../src/Api/Rest/Asset/V1/Form/ById/ReArrangeJsonApi.php#L15) |
| Add Rich Text Field | POST | `/rest/asset/v1/form/{id}/richText.json` | [`Rest\Asset\V1\Form\ById\RichTextJsonApi::postById()`](../src/Api/Rest/Asset/V1/Form/ById/RichTextJsonApi.php#L15) |
| Update Submit Button | POST | `/rest/asset/v1/form/{id}/submitButton.json` | [`Rest\Asset\V1\Form\ById\SubmitButtonJsonApi::postById()`](../src/Api/Rest/Asset/V1/Form/ById/SubmitButtonJsonApi.php#L15) |
| Get Thank You Page by Form Id | GET | `/rest/asset/v1/form/{id}/thankYouPage.json` | [`Rest\Asset\V1\Form\ById\ThankYouPageJsonApi::getById()`](../src/Api/Rest/Asset/V1/Form/ById/ThankYouPageJsonApi.php#L16) |
| Update Thank You Page | POST | `/rest/asset/v1/form/{id}/thankYouPage.json` | [`Rest\Asset\V1\Form\ById\ThankYouPageJsonApi::postById()`](../src/Api/Rest/Asset/V1/Form/ById/ThankYouPageJsonApi.php#L32) |
| Get Form Used By | GET | `/rest/asset/v1/form/{id}/usedBy.json` | [`Rest\Asset\V1\Form\ById\UsedByJsonApi::getById()`](../src/Api/Rest/Asset/V1/Form/ById/UsedByJsonApi.php#L16) |
| Get Forms | GET | `/rest/asset/v1/forms.json` | [`Rest\Asset\V1\FormsJsonApi::get()`](../src/Api/Rest/Asset/V1/FormsJsonApi.php#L15) |
| Create Form | POST | `/rest/asset/v1/forms.json` | [`Rest\Asset\V1\FormsJsonApi::post()`](../src/Api/Rest/Asset/V1/FormsJsonApi.php#L29) |
| Get Landing Page by Name | GET | `/rest/asset/v1/landingPage/byName.json` | [`Rest\Asset\V1\LandingPage\ByNameJsonApi::get()`](../src/Api/Rest/Asset/V1/LandingPage/ByNameJsonApi.php#L15) |
| Get Landing Page by Id | GET | `/rest/asset/v1/landingPage/{id}.json` | [`Rest\Asset\V1\LandingPage\IdJsonApi::get()`](../src/Api/Rest/Asset/V1/LandingPage/IdJsonApi.php#L16) |
| Update Landing Page Metadata | POST | `/rest/asset/v1/landingPage/{id}.json` | [`Rest\Asset\V1\LandingPage\IdJsonApi::post()`](../src/Api/Rest/Asset/V1/LandingPage/IdJsonApi.php#L32) |
| Approve Landing Page Draft | POST | `/rest/asset/v1/landingPage/{id}/approveDraft.json` | [`Rest\Asset\V1\LandingPage\ById\ApproveDraftJsonApi::postById()`](../src/Api/Rest/Asset/V1/LandingPage/ById/ApproveDraftJsonApi.php#L15) |
| Clone Landing Page | POST | `/rest/asset/v1/landingPage/{id}/clone.json` | [`Rest\Asset\V1\LandingPage\ById\CloneJsonApi::postById()`](../src/Api/Rest/Asset/V1/LandingPage/ById/CloneJsonApi.php#L15) |
| Get Landing Page Content | GET | `/rest/asset/v1/landingPage/{id}/content.json` | [`Rest\Asset\V1\LandingPage\ById\ContentJsonApi::getById()`](../src/Api/Rest/Asset/V1/LandingPage/ById/ContentJsonApi.php#L16) |
| Add Landing Page Content Section | POST | `/rest/asset/v1/landingPage/{id}/content.json` | [`Rest\Asset\V1\LandingPage\ById\ContentJsonApi::postById()`](../src/Api/Rest/Asset/V1/LandingPage/ById/ContentJsonApi.php#L32) |
| Update Landing Page Content Section | POST | `/rest/asset/v1/landingPage/{id}/content/{contentId}.json` | [`Rest\Asset\V1\LandingPage\ById\Content\ContentIdJsonApi::postById()`](../src/Api/Rest/Asset/V1/LandingPage/ById/Content/ContentIdJsonApi.php#L15) |
| Delete Landing Page Content Section | POST | `/rest/asset/v1/landingPage/{id}/content/{contentId}/delete.json` | [`Rest\Asset\V1\LandingPage\ById\Content\ByContentId\DeleteJsonApi::postByIdAndContentId()`](../src/Api/Rest/Asset/V1/LandingPage/ById/Content/ByContentId/DeleteJsonApi.php#L15) |
| Delete Landing Page | POST | `/rest/asset/v1/landingPage/{id}/delete.json` | [`Rest\Asset\V1\LandingPage\ById\DeleteJsonApi::postById()`](../src/Api/Rest/Asset/V1/LandingPage/ById/DeleteJsonApi.php#L15) |
| Discard Landing Page Draft | POST | `/rest/asset/v1/landingPage/{id}/discardDraft.json` | [`Rest\Asset\V1\LandingPage\ById\DiscardDraftJsonApi::postById()`](../src/Api/Rest/Asset/V1/LandingPage/ById/DiscardDraftJsonApi.php#L15) |
| Get Landing Page Dynamic Content | GET | `/rest/asset/v1/landingPage/{id}/dynamicContent/{contentId}.json` | [`Rest\Asset\V1\LandingPage\ById\DynamicContent\ContentIdJsonApi::getById()`](../src/Api/Rest/Asset/V1/LandingPage/ById/DynamicContent/ContentIdJsonApi.php#L17) |
| Update Landing Page Dynamic Content Section | POST | `/rest/asset/v1/landingPage/{id}/dynamicContent/{contentId}.json` | [`Rest\Asset\V1\LandingPage\ById\DynamicContent\ContentIdJsonApi::postById()`](../src/Api/Rest/Asset/V1/LandingPage/ById/DynamicContent/ContentIdJsonApi.php#L31) |
| Get Landing Page Full Content | GET | `/rest/asset/v1/landingPage/{id}/fullContent.json` | [`Rest\Asset\V1\LandingPage\ById\FullContentJsonApi::getById()`](../src/Api/Rest/Asset/V1/LandingPage/ById/FullContentJsonApi.php#L16) |
| Unapprove Landing Page | POST | `/rest/asset/v1/landingPage/{id}/unapprove.json` | [`Rest\Asset\V1\LandingPage\ById\UnapproveJsonApi::postById()`](../src/Api/Rest/Asset/V1/LandingPage/ById/UnapproveJsonApi.php#L15) |
| Update Landing Page Variable | POST | `/rest/asset/v1/landingPage/{id}/variable/{variableId}.json` | [`Rest\Asset\V1\LandingPage\ById\Variable\VariableIdJsonApi::postById()`](../src/Api/Rest/Asset/V1/LandingPage/ById/Variable/VariableIdJsonApi.php#L16) |
| Get Landing Page Variables | GET | `/rest/asset/v1/landingPage/{id}/variables.json` | [`Rest\Asset\V1\LandingPage\ById\VariablesJsonApi::getById()`](../src/Api/Rest/Asset/V1/LandingPage/ById/VariablesJsonApi.php#L16) |
| Get Landing Page Domains | GET | `/rest/asset/v1/landingPageDomains.json` | [`Rest\Asset\V1\LandingPageDomainsJsonApi::get()`](../src/Api/Rest/Asset/V1/LandingPageDomainsJsonApi.php#L15) |
| Get Landing Page Template by Name | GET | `/rest/asset/v1/landingPageTemplate/byName.json` | [`Rest\Asset\V1\LandingPageTemplate\ByNameJsonApi::get()`](../src/Api/Rest/Asset/V1/LandingPageTemplate/ByNameJsonApi.php#L15) |
| Get Landing Page Template by Id | GET | `/rest/asset/v1/landingPageTemplate/{id}.json` | [`Rest\Asset\V1\LandingPageTemplate\IdJsonApi::get()`](../src/Api/Rest/Asset/V1/LandingPageTemplate/IdJsonApi.php#L16) |
| Update Landing Page Template Metadata | POST | `/rest/asset/v1/landingPageTemplate/{id}.json` | [`Rest\Asset\V1\LandingPageTemplate\IdJsonApi::post()`](../src/Api/Rest/Asset/V1/LandingPageTemplate/IdJsonApi.php#L32) |
| Approve Landing Page Template Draft | POST | `/rest/asset/v1/landingPageTemplate/{id}/approveDraft.json` | [`Rest\Asset\V1\LandingPageTemplate\ById\ApproveDraftJsonApi::postById()`](../src/Api/Rest/Asset/V1/LandingPageTemplate/ById/ApproveDraftJsonApi.php#L15) |
| Clone Landing Page Template | POST | `/rest/asset/v1/landingPageTemplate/{id}/clone.json` | [`Rest\Asset\V1\LandingPageTemplate\ById\CloneJsonApi::postById()`](../src/Api/Rest/Asset/V1/LandingPageTemplate/ById/CloneJsonApi.php#L15) |
| Get Landing Page Template Content | GET | `/rest/asset/v1/landingPageTemplate/{id}/content.json` | [`Rest\Asset\V1\LandingPageTemplate\ById\ContentJsonApi::getById()`](../src/Api/Rest/Asset/V1/LandingPageTemplate/ById/ContentJsonApi.php#L17) |
| Update Landing Page Template Content | POST | `/rest/asset/v1/landingPageTemplate/{id}/content.json` | [`Rest\Asset\V1\LandingPageTemplate\ById\ContentJsonApi::postById()`](../src/Api/Rest/Asset/V1/LandingPageTemplate/ById/ContentJsonApi.php#L33) |
| Delete Landing Page Template | POST | `/rest/asset/v1/landingPageTemplate/{id}/delete.json` | [`Rest\Asset\V1\LandingPageTemplate\ById\DeleteJsonApi::postById()`](../src/Api/Rest/Asset/V1/LandingPageTemplate/ById/DeleteJsonApi.php#L15) |
| Discard Landing Page Template Draft | POST | `/rest/asset/v1/landingPageTemplate/{id}/discardDraft.json` | [`Rest\Asset\V1\LandingPageTemplate\ById\DiscardDraftJsonApi::postById()`](../src/Api/Rest/Asset/V1/LandingPageTemplate/ById/DiscardDraftJsonApi.php#L15) |
| Unapprove Landing Page Template | POST | `/rest/asset/v1/landingPageTemplate/{id}/unapprove.json` | [`Rest\Asset\V1\LandingPageTemplate\ById\UnapproveJsonApi::postById()`](../src/Api/Rest/Asset/V1/LandingPageTemplate/ById/UnapproveJsonApi.php#L15) |
| Get Landing Page Templates | GET | `/rest/asset/v1/landingPageTemplates.json` | [`Rest\Asset\V1\LandingPageTemplatesJsonApi::get()`](../src/Api/Rest/Asset/V1/LandingPageTemplatesJsonApi.php#L15) |
| Create Landing Page Template | POST | `/rest/asset/v1/landingPageTemplates.json` | [`Rest\Asset\V1\LandingPageTemplatesJsonApi::post()`](../src/Api/Rest/Asset/V1/LandingPageTemplatesJsonApi.php#L29) |
| Get Landing Pages | GET | `/rest/asset/v1/landingPages.json` | [`Rest\Asset\V1\LandingPagesJsonApi::get()`](../src/Api/Rest/Asset/V1/LandingPagesJsonApi.php#L15) |
| Create Landing Page | POST | `/rest/asset/v1/landingPages.json` | [`Rest\Asset\V1\LandingPagesJsonApi::post()`](../src/Api/Rest/Asset/V1/LandingPagesJsonApi.php#L29) |
| Get Program by Name | GET | `/rest/asset/v1/program/byName.json` | [`Rest\Asset\V1\Program\ByNameJsonApi::get()`](../src/Api/Rest/Asset/V1/Program/ByNameJsonApi.php#L15) |
| Get Programs by Tag | GET | `/rest/asset/v1/program/byTag.json` | [`Rest\Asset\V1\Program\ByTagJsonApi::get()`](../src/Api/Rest/Asset/V1/Program/ByTagJsonApi.php#L15) |
| Get Program by Id | GET | `/rest/asset/v1/program/{id}.json` | [`Rest\Asset\V1\Program\IdJsonApi::get()`](../src/Api/Rest/Asset/V1/Program/IdJsonApi.php#L15) |
| Update Program Metadata | POST | `/rest/asset/v1/program/{id}.json` | [`Rest\Asset\V1\Program\IdJsonApi::post()`](../src/Api/Rest/Asset/V1/Program/IdJsonApi.php#L29) |
| Approve Program | POST | `/rest/asset/v1/program/{id}/approve.json` | [`Rest\Asset\V1\Program\ById\ApproveJsonApi::postById()`](../src/Api/Rest/Asset/V1/Program/ById/ApproveJsonApi.php#L15) |
| Clone Program | POST | `/rest/asset/v1/program/{id}/clone.json` | [`Rest\Asset\V1\Program\ById\CloneJsonApi::postById()`](../src/Api/Rest/Asset/V1/Program/ById/CloneJsonApi.php#L15) |
| Delete Program | POST | `/rest/asset/v1/program/{id}/delete.json` | [`Rest\Asset\V1\Program\ById\DeleteJsonApi::postById()`](../src/Api/Rest/Asset/V1/Program/ById/DeleteJsonApi.php#L15) |
| Unapprove Program | POST | `/rest/asset/v1/program/{id}/unapprove.json` | [`Rest\Asset\V1\Program\ById\UnapproveJsonApi::postById()`](../src/Api/Rest/Asset/V1/Program/ById/UnapproveJsonApi.php#L15) |
| Get Smart List by Program Id | GET | `/rest/asset/v1/program/{programId}/smartList.json` | [`Rest\Asset\V1\Program\ByProgramId\SmartListJsonApi::getByProgramId()`](../src/Api/Rest/Asset/V1/Program/ByProgramId/SmartListJsonApi.php#L16) |
| Get Programs | GET | `/rest/asset/v1/programs.json` | [`Rest\Asset\V1\ProgramsJsonApi::get()`](../src/Api/Rest/Asset/V1/ProgramsJsonApi.php#L15) |
| Create Program | POST | `/rest/asset/v1/programs.json` | [`Rest\Asset\V1\ProgramsJsonApi::post()`](../src/Api/Rest/Asset/V1/ProgramsJsonApi.php#L29) |
| Get Landing Page Redirect Rule by Id | GET | `/rest/asset/v1/redirectRule/{id}.json` | [`Rest\Asset\V1\RedirectRule\IdJsonApi::get()`](../src/Api/Rest/Asset/V1/RedirectRule/IdJsonApi.php#L15) |
| Update Landing Page Redirect Rule | POST | `/rest/asset/v1/redirectRule/{id}.json` | [`Rest\Asset\V1\RedirectRule\IdJsonApi::post()`](../src/Api/Rest/Asset/V1/RedirectRule/IdJsonApi.php#L29) |
| Delete Landing Page Redirect Rule | POST | `/rest/asset/v1/redirectRule/{id}/delete.json` | [`Rest\Asset\V1\RedirectRule\ById\DeleteJsonApi::postById()`](../src/Api/Rest/Asset/V1/RedirectRule/ById/DeleteJsonApi.php#L15) |
| Get Landing Page Redirect Rules | GET | `/rest/asset/v1/redirectRules.json` | [`Rest\Asset\V1\RedirectRulesJsonApi::get()`](../src/Api/Rest/Asset/V1/RedirectRulesJsonApi.php#L15) |
| Create Landing Page Redirect Rule | POST | `/rest/asset/v1/redirectRules.json` | [`Rest\Asset\V1\RedirectRulesJsonApi::post()`](../src/Api/Rest/Asset/V1/RedirectRulesJsonApi.php#L29) |
| Get Segmentations | GET | `/rest/asset/v1/segmentation.json` | [`Rest\Asset\V1\SegmentationJsonApi::get()`](../src/Api/Rest/Asset/V1/SegmentationJsonApi.php#L15) |
| Get Segments For Segmentation | GET | `/rest/asset/v1/segmentation/{id}/segments.json` | [`Rest\Asset\V1\Segmentation\ById\SegmentsJsonApi::getById()`](../src/Api/Rest/Asset/V1/Segmentation/ById/SegmentsJsonApi.php#L16) |
| Get Smart Campaign by Name | GET | `/rest/asset/v1/smartCampaign/byName.json` | [`Rest\Asset\V1\SmartCampaign\ByNameJsonApi::get()`](../src/Api/Rest/Asset/V1/SmartCampaign/ByNameJsonApi.php#L15) |
| Get Smart Campaign Flow Step Types | GET | `/rest/asset/v1/smartCampaign/flowStepTypes.json` | [`Rest\Asset\V1\SmartCampaign\FlowStepTypesJsonApi::get()`](../src/Api/Rest/Asset/V1/SmartCampaign/FlowStepTypesJsonApi.php#L14) |
| Get Smart Campaign Flow Steps | GET | `/rest/asset/v1/smartCampaign/flowSteps.json` | [`Rest\Asset\V1\SmartCampaign\FlowStepsJsonApi::get()`](../src/Api/Rest/Asset/V1/SmartCampaign/FlowStepsJsonApi.php#L14) |
| Get Smart Campaign Rules | GET | `/rest/asset/v1/smartCampaign/rules.json` | [`Rest\Asset\V1\SmartCampaign\RulesJsonApi::get()`](../src/Api/Rest/Asset/V1/SmartCampaign/RulesJsonApi.php#L14) |
| Get Smart Campaign by Id | GET | `/rest/asset/v1/smartCampaign/{id}.json` | [`Rest\Asset\V1\SmartCampaign\IdJsonApi::get()`](../src/Api/Rest/Asset/V1/SmartCampaign/IdJsonApi.php#L18) |
| Update Smart Campaign | POST | `/rest/asset/v1/smartCampaign/{id}.json` | [`Rest\Asset\V1\SmartCampaign\IdJsonApi::post()`](../src/Api/Rest/Asset/V1/SmartCampaign/IdJsonApi.php#L34) |
| Activate Smart Campaign | POST | `/rest/asset/v1/smartCampaign/{id}/activate.json` | [`Rest\Asset\V1\SmartCampaign\ById\ActivateJsonApi::postById()`](../src/Api/Rest/Asset/V1/SmartCampaign/ById/ActivateJsonApi.php#L15) |
| Get Auto Suggest for Smart Campaign | GET | `/rest/asset/v1/smartCampaign/{id}/autoSuggest.json` | [`Rest\Asset\V1\SmartCampaign\ById\AutoSuggestJsonApi::getById()`](../src/Api/Rest/Asset/V1/SmartCampaign/ById/AutoSuggestJsonApi.php#L16) |
| Clone Smart Campaign | POST | `/rest/asset/v1/smartCampaign/{id}/clone.json` | [`Rest\Asset\V1\SmartCampaign\ById\CloneJsonApi::postById()`](../src/Api/Rest/Asset/V1/SmartCampaign/ById/CloneJsonApi.php#L15) |
| Deactivate Smart Campaign | POST | `/rest/asset/v1/smartCampaign/{id}/deactivate.json` | [`Rest\Asset\V1\SmartCampaign\ById\DeactivateJsonApi::postById()`](../src/Api/Rest/Asset/V1/SmartCampaign/ById/DeactivateJsonApi.php#L15) |
| Delete Smart Campaign | POST | `/rest/asset/v1/smartCampaign/{id}/delete.json` | [`Rest\Asset\V1\SmartCampaign\ById\DeleteJsonApi::postById()`](../src/Api/Rest/Asset/V1/SmartCampaign/ById/DeleteJsonApi.php#L15) |
| Add Step Choice | POST | `/rest/asset/v1/smartCampaign/{id}/flow/{stepId}/addChoice.json` | [`Rest\Asset\V1\SmartCampaign\ById\Flow\ByStepId\AddChoiceJsonApi::postByIdAndStepId()`](../src/Api/Rest/Asset/V1/SmartCampaign/ById/Flow/ByStepId/AddChoiceJsonApi.php#L15) |
| Update Flow Step Choice | POST | `/rest/asset/v1/smartCampaign/{id}/flow/{stepId}/choice/{choiceId}.json` | [`Rest\Asset\V1\SmartCampaign\ById\Flow\ByStepId\Choice\ChoiceIdJsonApi::postByIdAndStepId()`](../src/Api/Rest/Asset/V1/SmartCampaign/ById/Flow/ByStepId/Choice/ChoiceIdJsonApi.php#L16) |
| Remove Flow Step Choice | POST | `/rest/asset/v1/smartCampaign/{id}/flow/{stepId}/choice/{choiceId}/remove.json` | [`Rest\Asset\V1\SmartCampaign\ById\Flow\ByStepId\Choice\ByChoiceId\RemoveJsonApi::postByIdAndStepIdAndChoiceId()`](../src/Api/Rest/Asset/V1/SmartCampaign/ById/Flow/ByStepId/Choice/ByChoiceId/RemoveJsonApi.php#L15) |
| Reorder Flow Step Choice | POST | `/rest/asset/v1/smartCampaign/{id}/flow/{stepId}/choice/{choiceId}/reorder.json` | [`Rest\Asset\V1\SmartCampaign\ById\Flow\ByStepId\Choice\ByChoiceId\ReorderJsonApi::postByIdAndStepIdAndChoiceId()`](../src/Api/Rest/Asset/V1/SmartCampaign/ById/Flow/ByStepId/Choice/ByChoiceId/ReorderJsonApi.php#L16) |
| Remove Flow Step | POST | `/rest/asset/v1/smartCampaign/{id}/flow/{stepId}/remove.json` | [`Rest\Asset\V1\SmartCampaign\ById\Flow\ByStepId\RemoveJsonApi::postByIdAndStepId()`](../src/Api/Rest/Asset/V1/SmartCampaign/ById/Flow/ByStepId/RemoveJsonApi.php#L15) |
| Add Flow Step | POST | `/rest/asset/v1/smartCampaign/{id}/flows.json` | [`Rest\Asset\V1\SmartCampaign\ById\FlowsJsonApi::postById()`](../src/Api/Rest/Asset/V1/SmartCampaign/ById/FlowsJsonApi.php#L16) |
| Get Smart List by Smart Campaign Id | GET | `/rest/asset/v1/smartCampaign/{id}/smartList.json` | [`Rest\Asset\V1\SmartCampaign\ById\SmartListJsonApi::getById()`](../src/Api/Rest/Asset/V1/SmartCampaign/ById/SmartListJsonApi.php#L16) |
| Get Smart Campaign Used By | GET | `/rest/asset/v1/smartCampaign/{id}/usedBy.json` | [`Rest\Asset\V1\SmartCampaign\ById\UsedByJsonApi::getById()`](../src/Api/Rest/Asset/V1/SmartCampaign/ById/UsedByJsonApi.php#L16) |
| Get Smart Campaigns | GET | `/rest/asset/v1/smartCampaigns.json` | [`Rest\Asset\V1\SmartCampaignsJsonApi::get()`](../src/Api/Rest/Asset/V1/SmartCampaignsJsonApi.php#L15) |
| Create Smart Campaign | POST | `/rest/asset/v1/smartCampaigns.json` | [`Rest\Asset\V1\SmartCampaignsJsonApi::post()`](../src/Api/Rest/Asset/V1/SmartCampaignsJsonApi.php#L29) |
| Get Smart List by Name | GET | `/rest/asset/v1/smartList/byName.json` | [`Rest\Asset\V1\SmartList\ByNameJsonApi::get()`](../src/Api/Rest/Asset/V1/SmartList/ByNameJsonApi.php#L15) |
| Get Smart List Rules | GET | `/rest/asset/v1/smartList/rules.json` | [`Rest\Asset\V1\SmartList\RulesJsonApi::get()`](../src/Api/Rest/Asset/V1/SmartList/RulesJsonApi.php#L14) |
| Get Smart List by Id | GET | `/rest/asset/v1/smartList/{id}.json` | [`Rest\Asset\V1\SmartList\IdJsonApi::get()`](../src/Api/Rest/Asset/V1/SmartList/IdJsonApi.php#L16) |
| Get Auto Suggest for Smart List | GET | `/rest/asset/v1/smartList/{id}/autoSuggest.json` | [`Rest\Asset\V1\SmartList\ById\AutoSuggestJsonApi::getById()`](../src/Api/Rest/Asset/V1/SmartList/ById/AutoSuggestJsonApi.php#L16) |
| Clone Smart List | POST | `/rest/asset/v1/smartList/{id}/clone.json` | [`Rest\Asset\V1\SmartList\ById\CloneJsonApi::postById()`](../src/Api/Rest/Asset/V1/SmartList/ById/CloneJsonApi.php#L15) |
| Delete Smart List | POST | `/rest/asset/v1/smartList/{id}/delete.json` | [`Rest\Asset\V1\SmartList\ById\DeleteJsonApi::postById()`](../src/Api/Rest/Asset/V1/SmartList/ById/DeleteJsonApi.php#L15) |
| Update Filter Logic | POST | `/rest/asset/v1/smartList/{id}/filterLogic.json` | [`Rest\Asset\V1\SmartList\ById\FilterLogicJsonApi::postById()`](../src/Api/Rest/Asset/V1/SmartList/ById/FilterLogicJsonApi.php#L16) |
| Reorder Rules | POST | `/rest/asset/v1/smartList/{id}/reorder.json` | [`Rest\Asset\V1\SmartList\ById\ReorderJsonApi::postById()`](../src/Api/Rest/Asset/V1/SmartList/ById/ReorderJsonApi.php#L16) |
| Update Rule | POST | `/rest/asset/v1/smartList/{id}/rule/{ruleId}.json` | [`Rest\Asset\V1\SmartList\ById\Rule\RuleIdJsonApi::postById()`](../src/Api/Rest/Asset/V1/SmartList/ById/Rule/RuleIdJsonApi.php#L16) |
| Delete Rule | POST | `/rest/asset/v1/smartList/{id}/rule/{ruleId}/delete.json` | [`Rest\Asset\V1\SmartList\ById\Rule\ByRuleId\DeleteJsonApi::postByIdAndRuleId()`](../src/Api/Rest/Asset/V1/SmartList/ById/Rule/ByRuleId/DeleteJsonApi.php#L15) |
| Remove Rule Constraint | POST | `/rest/asset/v1/smartList/{id}/rule/{ruleId}/removeConstraint.json` | [`Rest\Asset\V1\SmartList\ById\Rule\ByRuleId\RemoveConstraintJsonApi::postByIdAndRuleId()`](../src/Api/Rest/Asset/V1/SmartList/ById/Rule/ByRuleId/RemoveConstraintJsonApi.php#L16) |
| Add Rule | POST | `/rest/asset/v1/smartList/{id}/rules.json` | [`Rest\Asset\V1\SmartList\ById\RulesJsonApi::postById()`](../src/Api/Rest/Asset/V1/SmartList/ById/RulesJsonApi.php#L16) |
| Delete All Rules | POST | `/rest/asset/v1/smartList/{id}/rules/delete.json` | [`Rest\Asset\V1\SmartList\ById\Rules\DeleteJsonApi::postById()`](../src/Api/Rest/Asset/V1/SmartList/ById/Rules/DeleteJsonApi.php#L15) |
| Get Smart Lists | GET | `/rest/asset/v1/smartLists.json` | [`Rest\Asset\V1\SmartListsJsonApi::get()`](../src/Api/Rest/Asset/V1/SmartListsJsonApi.php#L15) |
| Create Smart List | POST | `/rest/asset/v1/smartLists.json` | [`Rest\Asset\V1\SmartListsJsonApi::post()`](../src/Api/Rest/Asset/V1/SmartListsJsonApi.php#L29) |
| Get Snippet by Id | GET | `/rest/asset/v1/snippet/{id}.json` | [`Rest\Asset\V1\Snippet\IdJsonApi::get()`](../src/Api/Rest/Asset/V1/Snippet/IdJsonApi.php#L16) |
| Update Snippet Metadata | POST | `/rest/asset/v1/snippet/{id}.json` | [`Rest\Asset\V1\Snippet\IdJsonApi::post()`](../src/Api/Rest/Asset/V1/Snippet/IdJsonApi.php#L32) |
| Approve Snippet Draft | POST | `/rest/asset/v1/snippet/{id}/approveDraft.json` | [`Rest\Asset\V1\Snippet\ById\ApproveDraftJsonApi::postById()`](../src/Api/Rest/Asset/V1/Snippet/ById/ApproveDraftJsonApi.php#L15) |
| Clone Snippet | POST | `/rest/asset/v1/snippet/{id}/clone.json` | [`Rest\Asset\V1\Snippet\ById\CloneJsonApi::postById()`](../src/Api/Rest/Asset/V1/Snippet/ById/CloneJsonApi.php#L15) |
| Get Snippet Content | GET | `/rest/asset/v1/snippet/{id}/content.json` | [`Rest\Asset\V1\Snippet\ById\ContentJsonApi::getById()`](../src/Api/Rest/Asset/V1/Snippet/ById/ContentJsonApi.php#L16) |
| Update Snippet Content | POST | `/rest/asset/v1/snippet/{id}/content.json` | [`Rest\Asset\V1\Snippet\ById\ContentJsonApi::postById()`](../src/Api/Rest/Asset/V1/Snippet/ById/ContentJsonApi.php#L32) |
| Delete Snippet | POST | `/rest/asset/v1/snippet/{id}/delete.json` | [`Rest\Asset\V1\Snippet\ById\DeleteJsonApi::postById()`](../src/Api/Rest/Asset/V1/Snippet/ById/DeleteJsonApi.php#L15) |
| Discard Snippet Draft | POST | `/rest/asset/v1/snippet/{id}/discardDraft.json` | [`Rest\Asset\V1\Snippet\ById\DiscardDraftJsonApi::postById()`](../src/Api/Rest/Asset/V1/Snippet/ById/DiscardDraftJsonApi.php#L15) |
| Get Dynamic Content | GET | `/rest/asset/v1/snippet/{id}/dynamicContent.json` | [`Rest\Asset\V1\Snippet\ById\DynamicContentJsonApi::getById()`](../src/Api/Rest/Asset/V1/Snippet/ById/DynamicContentJsonApi.php#L16) |
| Update Snippet Dynamic Content | POST | `/rest/asset/v1/snippet/{id}/dynamicContent/{segmentId}.json` | [`Rest\Asset\V1\Snippet\ById\DynamicContent\SegmentIdJsonApi::postById()`](../src/Api/Rest/Asset/V1/Snippet/ById/DynamicContent/SegmentIdJsonApi.php#L15) |
| Unapprove Snippet | POST | `/rest/asset/v1/snippet/{id}/unapprove.json` | [`Rest\Asset\V1\Snippet\ById\UnapproveJsonApi::postById()`](../src/Api/Rest/Asset/V1/Snippet/ById/UnapproveJsonApi.php#L15) |
| Get Snippets | GET | `/rest/asset/v1/snippets.json` | [`Rest\Asset\V1\SnippetsJsonApi::get()`](../src/Api/Rest/Asset/V1/SnippetsJsonApi.php#L15) |
| Create Snippet | POST | `/rest/asset/v1/snippets.json` | [`Rest\Asset\V1\SnippetsJsonApi::post()`](../src/Api/Rest/Asset/V1/SnippetsJsonApi.php#L29) |
| Get Static List by Name | GET | `/rest/asset/v1/staticList/byName.json` | [`Rest\Asset\V1\StaticList\ByNameJsonApi::get()`](../src/Api/Rest/Asset/V1/StaticList/ByNameJsonApi.php#L15) |
| Get Static List by Id | GET | `/rest/asset/v1/staticList/{id}.json` | [`Rest\Asset\V1\StaticList\IdJsonApi::get()`](../src/Api/Rest/Asset/V1/StaticList/IdJsonApi.php#L16) |
| Update Static List Metadata | POST | `/rest/asset/v1/staticList/{id}.json` | [`Rest\Asset\V1\StaticList\IdJsonApi::post()`](../src/Api/Rest/Asset/V1/StaticList/IdJsonApi.php#L30) |
| Delete Static List | POST | `/rest/asset/v1/staticList/{id}/delete.json` | [`Rest\Asset\V1\StaticList\ById\DeleteJsonApi::postById()`](../src/Api/Rest/Asset/V1/StaticList/ById/DeleteJsonApi.php#L15) |
| Get Static Lists | GET | `/rest/asset/v1/staticLists.json` | [`Rest\Asset\V1\StaticListsJsonApi::get()`](../src/Api/Rest/Asset/V1/StaticListsJsonApi.php#L15) |
| Create Static List | POST | `/rest/asset/v1/staticLists.json` | [`Rest\Asset\V1\StaticListsJsonApi::post()`](../src/Api/Rest/Asset/V1/StaticListsJsonApi.php#L29) |
| Get Tag By Name | GET | `/rest/asset/v1/tagType/byName.json` | [`Rest\Asset\V1\TagType\ByNameJsonApi::get()`](../src/Api/Rest/Asset/V1/TagType/ByNameJsonApi.php#L15) |
| Get Tag Types | GET | `/rest/asset/v1/tagTypes.json` | [`Rest\Asset\V1\TagTypesJsonApi::get()`](../src/Api/Rest/Asset/V1/TagTypesJsonApi.php#L15) |
| Create Email | POST | `/rest/asset/v2/email` | [`Rest\Asset\V2\EmailApi::post()`](../src/Api/Rest/Asset/V2/EmailApi.php#L18) |
| Bulk Delete Emails | POST | `/rest/asset/v2/email/bulk/delete` | [`Rest\Asset\V2\Email\Bulk\DeleteApi::post()`](../src/Api/Rest/Asset/V2/Email/Bulk/DeleteApi.php#L15) |
| Bulk Get Emails | POST | `/rest/asset/v2/email/bulk/get` | [`Rest\Asset\V2\Email\Bulk\GetApi::post()`](../src/Api/Rest/Asset/V2/Email/Bulk/GetApi.php#L15) |
| Bulk Get Emails Used By | POST | `/rest/asset/v2/email/bulk/usedby` | [`Rest\Asset\V2\Email\Bulk\UsedbyApi::post()`](../src/Api/Rest/Asset/V2/Email/Bulk/UsedbyApi.php#L15) |
| Clone Email | POST | `/rest/asset/v2/email/clone` | [`Rest\Asset\V2\Email\CloneModelApi::post()`](../src/Api/Rest/Asset/V2/Email/CloneModelApi.php#L15) |
| List Emails | GET | `/rest/asset/v2/email/filter` | [`Rest\Asset\V2\Email\FilterApi::get()`](../src/Api/Rest/Asset/V2/Email/FilterApi.php#L15) |
| Update Email Status | POST | `/rest/asset/v2/email/state/transition` | [`Rest\Asset\V2\Email\State\TransitionApi::post()`](../src/Api/Rest/Asset/V2/Email/State/TransitionApi.php#L15) |
| Get Email Used By | POST | `/rest/asset/v2/email/usedby` | [`Rest\Asset\V2\Email\UsedbyApi::post()`](../src/Api/Rest/Asset/V2/Email/UsedbyApi.php#L15) |
| Get Email by Id | GET | `/rest/asset/v2/email/{id}` | [`Rest\Asset\V2\EmailApi::getById()`](../src/Api/Rest/Asset/V2/EmailApi.php#L39) |
| Delete Email | POST | `/rest/asset/v2/email/{id}/delete` | [`Rest\Asset\V2\Email\ById\DeleteApi::postById()`](../src/Api/Rest/Asset/V2/Email/ById/DeleteApi.php#L16) |
| Update Email | POST | `/rest/asset/v2/email/{id}/update` | [`Rest\Asset\V2\Email\ById\UpdateApi::postById()`](../src/Api/Rest/Asset/V2/Email/ById/UpdateApi.php#L16) |
| Create Email Template | POST | `/rest/asset/v2/emailtemplate` | [`Rest\Asset\V2\EmailtemplateApi::post()`](../src/Api/Rest/Asset/V2/EmailtemplateApi.php#L18) |
| Bulk Delete Email Templates | POST | `/rest/asset/v2/emailtemplate/bulk/delete` | [`Rest\Asset\V2\Emailtemplate\Bulk\DeleteApi::post()`](../src/Api/Rest/Asset/V2/Emailtemplate/Bulk/DeleteApi.php#L15) |
| Bulk Get Email Templates | POST | `/rest/asset/v2/emailtemplate/bulk/get` | [`Rest\Asset\V2\Emailtemplate\Bulk\GetApi::post()`](../src/Api/Rest/Asset/V2/Emailtemplate/Bulk/GetApi.php#L15) |
| Bulk Get Email Templates Used By | POST | `/rest/asset/v2/emailtemplate/bulk/usedby` | [`Rest\Asset\V2\Emailtemplate\Bulk\UsedbyApi::post()`](../src/Api/Rest/Asset/V2/Emailtemplate/Bulk/UsedbyApi.php#L15) |
| Clone Email Template | POST | `/rest/asset/v2/emailtemplate/clone` | [`Rest\Asset\V2\Emailtemplate\CloneModelApi::post()`](../src/Api/Rest/Asset/V2/Emailtemplate/CloneModelApi.php#L15) |
| List Email Templates | GET | `/rest/asset/v2/emailtemplate/filter` | [`Rest\Asset\V2\Emailtemplate\FilterApi::get()`](../src/Api/Rest/Asset/V2/Emailtemplate/FilterApi.php#L15) |
| Update Email Template Status | POST | `/rest/asset/v2/emailtemplate/state/transition` | [`Rest\Asset\V2\Emailtemplate\State\TransitionApi::post()`](../src/Api/Rest/Asset/V2/Emailtemplate/State/TransitionApi.php#L15) |
| Get Email Template Used By | POST | `/rest/asset/v2/emailtemplate/usedby` | [`Rest\Asset\V2\Emailtemplate\UsedbyApi::post()`](../src/Api/Rest/Asset/V2/Emailtemplate/UsedbyApi.php#L15) |
| Get Email Template by Id | GET | `/rest/asset/v2/emailtemplate/{id}` | [`Rest\Asset\V2\EmailtemplateApi::getById()`](../src/Api/Rest/Asset/V2/EmailtemplateApi.php#L39) |
| Delete Email Template | POST | `/rest/asset/v2/emailtemplate/{id}/delete` | [`Rest\Asset\V2\Emailtemplate\ById\DeleteApi::postById()`](../src/Api/Rest/Asset/V2/Emailtemplate/ById/DeleteApi.php#L16) |
| Update Email Template | POST | `/rest/asset/v2/emailtemplate/{id}/update` | [`Rest\Asset\V2\Emailtemplate\ById\UpdateApi::postById()`](../src/Api/Rest/Asset/V2/Emailtemplate/ById/UpdateApi.php#L16) |
| Create Fragment | POST | `/rest/asset/v2/fragment` | [`Rest\Asset\V2\FragmentApi::post()`](../src/Api/Rest/Asset/V2/FragmentApi.php#L18) |
| Bulk Delete Fragments | POST | `/rest/asset/v2/fragment/bulk/delete` | [`Rest\Asset\V2\Fragment\Bulk\DeleteApi::post()`](../src/Api/Rest/Asset/V2/Fragment/Bulk/DeleteApi.php#L15) |
| Bulk Get Fragments | POST | `/rest/asset/v2/fragment/bulk/get` | [`Rest\Asset\V2\Fragment\Bulk\GetApi::post()`](../src/Api/Rest/Asset/V2/Fragment/Bulk/GetApi.php#L15) |
| Bulk Get Fragments Used By | POST | `/rest/asset/v2/fragment/bulk/usedby` | [`Rest\Asset\V2\Fragment\Bulk\UsedbyApi::post()`](../src/Api/Rest/Asset/V2/Fragment/Bulk/UsedbyApi.php#L15) |
| Clone Fragment | POST | `/rest/asset/v2/fragment/clone` | [`Rest\Asset\V2\Fragment\CloneModelApi::post()`](../src/Api/Rest/Asset/V2/Fragment/CloneModelApi.php#L15) |
| List Fragments | GET | `/rest/asset/v2/fragment/filter` | [`Rest\Asset\V2\Fragment\FilterApi::get()`](../src/Api/Rest/Asset/V2/Fragment/FilterApi.php#L15) |
| Update Fragment Status | POST | `/rest/asset/v2/fragment/state/transition` | [`Rest\Asset\V2\Fragment\State\TransitionApi::post()`](../src/Api/Rest/Asset/V2/Fragment/State/TransitionApi.php#L15) |
| Get Fragment Used By | POST | `/rest/asset/v2/fragment/usedby` | [`Rest\Asset\V2\Fragment\UsedbyApi::post()`](../src/Api/Rest/Asset/V2/Fragment/UsedbyApi.php#L15) |
| Get Fragment by Id | GET | `/rest/asset/v2/fragment/{id}` | [`Rest\Asset\V2\FragmentApi::getById()`](../src/Api/Rest/Asset/V2/FragmentApi.php#L39) |
| Delete Fragment | POST | `/rest/asset/v2/fragment/{id}/delete` | [`Rest\Asset\V2\Fragment\ById\DeleteApi::postById()`](../src/Api/Rest/Asset/V2/Fragment/ById/DeleteApi.php#L16) |
| Update Fragment | POST | `/rest/asset/v2/fragment/{id}/update` | [`Rest\Asset\V2\Fragment\ById\UpdateApi::postById()`](../src/Api/Rest/Asset/V2/Fragment/ById/UpdateApi.php#L16) |
| Get Lead Activities | GET | `/rest/v1/activities.json` | [`Rest\V1\ActivitiesJsonApi::get()`](../src/Api/Rest/V1/ActivitiesJsonApi.php#L15) |
| Get Deleted Leads | GET | `/rest/v1/activities/deletedleads.json` | [`Rest\V1\Activities\DeletedleadsJsonApi::get()`](../src/Api/Rest/V1/Activities/DeletedleadsJsonApi.php#L15) |
| Add Custom Activities | POST | `/rest/v1/activities/external.json` | [`Rest\V1\Activities\ExternalJsonApi::post()`](../src/Api/Rest/V1/Activities/ExternalJsonApi.php#L14) |
| Create Custom Activity Type | POST | `/rest/v1/activities/external/type.json` | [`Rest\V1\Activities\External\TypeJsonApi::post()`](../src/Api/Rest/V1/Activities/External/TypeJsonApi.php#L14) |
| Update Custom Activity Type | POST | `/rest/v1/activities/external/type/{apiName}.json` | [`Rest\V1\Activities\External\Type\ApiNameJsonApi::post()`](../src/Api/Rest/V1/Activities/External/Type/ApiNameJsonApi.php#L15) |
| Approve Custom Activity Type | POST | `/rest/v1/activities/external/type/{apiName}/approve.json` | [`Rest\V1\Activities\External\Type\ByApiName\ApproveJsonApi::postByApiName()`](../src/Api/Rest/V1/Activities/External/Type/ByApiName/ApproveJsonApi.php#L15) |
| Create Custom Activity Type Attributes | POST | `/rest/v1/activities/external/type/{apiName}/attributes/create.json` | [`Rest\V1\Activities\External\Type\ByApiName\Attributes\CreateJsonApi::postByApiName()`](../src/Api/Rest/V1/Activities/External/Type/ByApiName/Attributes/CreateJsonApi.php#L15) |
| Delete Custom Activity Type Attributes | POST | `/rest/v1/activities/external/type/{apiName}/attributes/delete.json` | [`Rest\V1\Activities\External\Type\ByApiName\Attributes\DeleteJsonApi::postByApiName()`](../src/Api/Rest/V1/Activities/External/Type/ByApiName/Attributes/DeleteJsonApi.php#L15) |
| Update Custom Activity Type Attributes | POST | `/rest/v1/activities/external/type/{apiName}/attributes/update.json` | [`Rest\V1\Activities\External\Type\ByApiName\Attributes\UpdateJsonApi::postByApiName()`](../src/Api/Rest/V1/Activities/External/Type/ByApiName/Attributes/UpdateJsonApi.php#L15) |
| Delete Custom Activity Type | POST | `/rest/v1/activities/external/type/{apiName}/delete.json` | [`Rest\V1\Activities\External\Type\ByApiName\DeleteJsonApi::postByApiName()`](../src/Api/Rest/V1/Activities/External/Type/ByApiName/DeleteJsonApi.php#L15) |
| Describe Custom Activity Type | GET | `/rest/v1/activities/external/type/{apiName}/describe.json` | [`Rest\V1\Activities\External\Type\ByApiName\DescribeJsonApi::getByApiName()`](../src/Api/Rest/V1/Activities/External/Type/ByApiName/DescribeJsonApi.php#L16) |
| Discard Custom Activity Type Draft | POST | `/rest/v1/activities/external/type/{apiName}/discardDraft.json` | [`Rest\V1\Activities\External\Type\ByApiName\DiscardDraftJsonApi::postByApiName()`](../src/Api/Rest/V1/Activities/External/Type/ByApiName/DiscardDraftJsonApi.php#L15) |
| Get Custom Activity Types | GET | `/rest/v1/activities/external/types.json` | [`Rest\V1\Activities\External\TypesJsonApi::get()`](../src/Api/Rest/V1/Activities/External/TypesJsonApi.php#L14) |
| Get Lead Changes | GET | `/rest/v1/activities/leadchanges.json` | [`Rest\V1\Activities\LeadchangesJsonApi::get()`](../src/Api/Rest/V1/Activities/LeadchangesJsonApi.php#L15) |
| Get Paging Token | GET | `/rest/v1/activities/pagingtoken.json` | [`Rest\V1\Activities\PagingtokenJsonApi::get()`](../src/Api/Rest/V1/Activities/PagingtokenJsonApi.php#L15) |
| Get Activity Types | GET | `/rest/v1/activities/types.json` | [`Rest\V1\Activities\TypesJsonApi::get()`](../src/Api/Rest/V1/Activities/TypesJsonApi.php#L14) |
| Get Campaigns | GET | `/rest/v1/campaigns.json` | [`Rest\V1\CampaignsJsonApi::get()`](../src/Api/Rest/V1/CampaignsJsonApi.php#L15) |
| Get Campaign By Id | GET | `/rest/v1/campaigns/{campaignId}.json` | [`Rest\V1\Campaigns\CampaignIdJsonApi::get()`](../src/Api/Rest/V1/Campaigns/CampaignIdJsonApi.php#L15) |
| Schedule Campaign | POST | `/rest/v1/campaigns/{campaignId}/schedule.json` | [`Rest\V1\Campaigns\ByCampaignId\ScheduleJsonApi::postByCampaignId()`](../src/Api/Rest/V1/Campaigns/ByCampaignId/ScheduleJsonApi.php#L15) |
| Request Campaign | POST | `/rest/v1/campaigns/{campaignId}/trigger.json` | [`Rest\V1\Campaigns\ByCampaignId\TriggerJsonApi::postByCampaignId()`](../src/Api/Rest/V1/Campaigns/ByCampaignId/TriggerJsonApi.php#L15) |
| Get Companies | GET | `/rest/v1/companies.json` | [`Rest\V1\CompaniesJsonApi::get()`](../src/Api/Rest/V1/CompaniesJsonApi.php#L15) |
| Sync Companies | POST | `/rest/v1/companies.json` | [`Rest\V1\CompaniesJsonApi::post()`](../src/Api/Rest/V1/CompaniesJsonApi.php#L29) |
| Delete Companies | POST | `/rest/v1/companies/delete.json` | [`Rest\V1\Companies\DeleteJsonApi::post()`](../src/Api/Rest/V1/Companies/DeleteJsonApi.php#L14) |
| Describe Companies | GET | `/rest/v1/companies/describe.json` | [`Rest\V1\Companies\DescribeJsonApi::get()`](../src/Api/Rest/V1/Companies/DescribeJsonApi.php#L14) |
| Get Company Fields | GET | `/rest/v1/companies/schema/fields.json` | [`Rest\V1\Companies\Schema\FieldsJsonApi::get()`](../src/Api/Rest/V1/Companies/Schema/FieldsJsonApi.php#L15) |
| Get Company Field by Name | GET | `/rest/v1/companies/schema/fields/{fieldApiName}.json` | [`Rest\V1\Companies\Schema\Fields\FieldApiNameJsonApi::get()`](../src/Api/Rest/V1/Companies/Schema/Fields/FieldApiNameJsonApi.php#L15) |
| List Custom Objects | GET | `/rest/v1/customobjects.json` | [`Rest\V1\CustomobjectsJsonApi::get()`](../src/Api/Rest/V1/CustomobjectsJsonApi.php#L15) |
| List Custom Object Types | GET | `/rest/v1/customobjects/schema.json` | [`Rest\V1\Customobjects\SchemaJsonApi::get()`](../src/Api/Rest/V1/Customobjects/SchemaJsonApi.php#L15) |
| Sync Custom Object Type | POST | `/rest/v1/customobjects/schema.json` | [`Rest\V1\Customobjects\SchemaJsonApi::post()`](../src/Api/Rest/V1/Customobjects/SchemaJsonApi.php#L29) |
| Get Custom Object Type Field Data Types | GET | `/rest/v1/customobjects/schema/fieldDataTypes.json` | [`Rest\V1\Customobjects\Schema\FieldDataTypesJsonApi::get()`](../src/Api/Rest/V1/Customobjects/Schema/FieldDataTypesJsonApi.php#L14) |
| Get Custom Object Linkable Objects | GET | `/rest/v1/customobjects/schema/linkableObjects.json` | [`Rest\V1\Customobjects\Schema\LinkableObjectsJsonApi::get()`](../src/Api/Rest/V1/Customobjects/Schema/LinkableObjectsJsonApi.php#L14) |
| Add Custom Object Type Fields | POST | `/rest/v1/customobjects/schema/{apiName}/addField.json` | [`Rest\V1\Customobjects\Schema\ByApiName\AddFieldJsonApi::postByApiName()`](../src/Api/Rest/V1/Customobjects/Schema/ByApiName/AddFieldJsonApi.php#L15) |
| Approve Custom Object Type | POST | `/rest/v1/customobjects/schema/{apiName}/approve.json` | [`Rest\V1\Customobjects\Schema\ByApiName\ApproveJsonApi::postByApiName()`](../src/Api/Rest/V1/Customobjects/Schema/ByApiName/ApproveJsonApi.php#L15) |
| Delete Custom Object Type | POST | `/rest/v1/customobjects/schema/{apiName}/delete.json` | [`Rest\V1\Customobjects\Schema\ByApiName\DeleteJsonApi::postByApiName()`](../src/Api/Rest/V1/Customobjects/Schema/ByApiName/DeleteJsonApi.php#L15) |
| Delete Custom Object Type Fields | POST | `/rest/v1/customobjects/schema/{apiName}/deleteField.json` | [`Rest\V1\Customobjects\Schema\ByApiName\DeleteFieldJsonApi::postByApiName()`](../src/Api/Rest/V1/Customobjects/Schema/ByApiName/DeleteFieldJsonApi.php#L15) |
| Get Custom Object Dependent Assets | GET | `/rest/v1/customobjects/schema/{apiName}/dependentAssets.json` | [`Rest\V1\Customobjects\Schema\ByApiName\DependentAssetsJsonApi::getByApiName()`](../src/Api/Rest/V1/Customobjects/Schema/ByApiName/DependentAssetsJsonApi.php#L15) |
| Describe Custom Object Type | GET | `/rest/v1/customobjects/schema/{apiName}/describe.json` | [`Rest\V1\Customobjects\Schema\ByApiName\DescribeJsonApi::getByApiName()`](../src/Api/Rest/V1/Customobjects/Schema/ByApiName/DescribeJsonApi.php#L16) |
| Discard Custom Object Type Draft | POST | `/rest/v1/customobjects/schema/{apiName}/discardDraft.json` | [`Rest\V1\Customobjects\Schema\ByApiName\DiscardDraftJsonApi::postByApiName()`](../src/Api/Rest/V1/Customobjects/Schema/ByApiName/DiscardDraftJsonApi.php#L15) |
| Update Custom Object Type Field | POST | `/rest/v1/customobjects/schema/{apiName}/{fieldApiName}/updateField.json` | [`Rest\V1\Customobjects\Schema\ByApiName\ByFieldApiName\UpdateFieldJsonApi::postByApiNameAndFieldApiName()`](../src/Api/Rest/V1/Customobjects/Schema/ByApiName/ByFieldApiName/UpdateFieldJsonApi.php#L15) |
| Get Custom Objects | GET | `/rest/v1/customobjects/{customObjectName}.json` | [`Rest\V1\Customobjects\CustomObjectNameJsonApi::get()`](../src/Api/Rest/V1/Customobjects/CustomObjectNameJsonApi.php#L16) |
| Sync Custom Objects | POST | `/rest/v1/customobjects/{customObjectName}.json` | [`Rest\V1\Customobjects\CustomObjectNameJsonApi::post()`](../src/Api/Rest/V1/Customobjects/CustomObjectNameJsonApi.php#L35) |
| Delete Custom Objects | POST | `/rest/v1/customobjects/{customObjectName}/delete.json` | [`Rest\V1\Customobjects\ByCustomObjectName\DeleteJsonApi::postByCustomObjectName()`](../src/Api/Rest/V1/Customobjects/ByCustomObjectName/DeleteJsonApi.php#L15) |
| Describe Custom Objects | GET | `/rest/v1/customobjects/{customObjectName}/describe.json` | [`Rest\V1\Customobjects\ByCustomObjectName\DescribeJsonApi::getByCustomObjectName()`](../src/Api/Rest/V1/Customobjects/ByCustomObjectName/DescribeJsonApi.php#L15) |
| Get Lead by Id | GET | `/rest/v1/lead/{leadId}.json` | [`Rest\V1\Lead\LeadIdJsonApi::get()`](../src/Api/Rest/V1/Lead/LeadIdJsonApi.php#L16) |
| Get Leads by Filter Type | GET | `/rest/v1/leads.json` | [`Rest\V1\LeadsJsonApi::get()`](../src/Api/Rest/V1/LeadsJsonApi.php#L15) |
| Sync Leads | POST | `/rest/v1/leads.json` | [`Rest\V1\LeadsJsonApi::post()`](../src/Api/Rest/V1/LeadsJsonApi.php#L29) |
| Delete Leads | POST | `/rest/v1/leads/delete.json` | [`Rest\V1\Leads\DeleteJsonApi::post()`](../src/Api/Rest/V1/Leads/DeleteJsonApi.php#L15) |
| Describe Lead | GET | `/rest/v1/leads/describe.json` | [`Rest\V1\Leads\DescribeJsonApi::get()`](../src/Api/Rest/V1/Leads/DescribeJsonApi.php#L14) |
| Describe Lead2 | GET | `/rest/v1/leads/describe2.json` | [`Rest\V1\Leads\Describe2JsonApi::get()`](../src/Api/Rest/V1/Leads/Describe2JsonApi.php#L14) |
| Get Lead Partitions | GET | `/rest/v1/leads/partitions.json` | [`Rest\V1\Leads\PartitionsJsonApi::get()`](../src/Api/Rest/V1/Leads/PartitionsJsonApi.php#L14) |
| Update Lead Partition | POST | `/rest/v1/leads/partitions.json` | [`Rest\V1\Leads\PartitionsJsonApi::post()`](../src/Api/Rest/V1/Leads/PartitionsJsonApi.php#L26) |
| Get Leads by Program Id | GET | `/rest/v1/leads/programs/{programId}.json` | [`Rest\V1\Leads\Programs\ProgramIdJsonApi::get()`](../src/Api/Rest/V1/Leads/Programs/ProgramIdJsonApi.php#L16) |
| Change Lead Program Status | POST | `/rest/v1/leads/programs/{programId}/status.json` | [`Rest\V1\Leads\Programs\ByProgramId\StatusJsonApi::postByProgramId()`](../src/Api/Rest/V1/Leads/Programs/ByProgramId/StatusJsonApi.php#L15) |
| Push Lead to Marketo | POST | `/rest/v1/leads/push.json` | [`Rest\V1\Leads\PushJsonApi::post()`](../src/Api/Rest/V1/Leads/PushJsonApi.php#L14) |
| Get Lead Fields | GET | `/rest/v1/leads/schema/fields.json` | [`Rest\V1\Leads\Schema\FieldsJsonApi::get()`](../src/Api/Rest/V1/Leads/Schema/FieldsJsonApi.php#L15) |
| Create Lead Fields | POST | `/rest/v1/leads/schema/fields.json` | [`Rest\V1\Leads\Schema\FieldsJsonApi::post()`](../src/Api/Rest/V1/Leads/Schema/FieldsJsonApi.php#L29) |
| Get Lead Field by Name | GET | `/rest/v1/leads/schema/fields/{fieldApiName}.json` | [`Rest\V1\Leads\Schema\Fields\FieldApiNameJsonApi::get()`](../src/Api/Rest/V1/Leads/Schema/Fields/FieldApiNameJsonApi.php#L15) |
| Update Lead Field | POST | `/rest/v1/leads/schema/fields/{fieldApiName}.json` | [`Rest\V1\Leads\Schema\Fields\FieldApiNameJsonApi::post()`](../src/Api/Rest/V1/Leads/Schema/Fields/FieldApiNameJsonApi.php#L29) |
| Submit Form | POST | `/rest/v1/leads/submitForm.json` | [`Rest\V1\Leads\SubmitFormJsonApi::post()`](../src/Api/Rest/V1/Leads/SubmitFormJsonApi.php#L14) |
| Associate Lead | POST | `/rest/v1/leads/{leadId}/associate.json` | [`Rest\V1\Leads\ByLeadId\AssociateJsonApi::postByLeadId()`](../src/Api/Rest/V1/Leads/ByLeadId/AssociateJsonApi.php#L16) |
| Get Lists by Lead Id | GET | `/rest/v1/leads/{leadId}/listMembership.json` | [`Rest\V1\Leads\ByLeadId\ListMembershipJsonApi::getByLeadId()`](../src/Api/Rest/V1/Leads/ByLeadId/ListMembershipJsonApi.php#L16) |
| Merge Leads | POST | `/rest/v1/leads/{leadId}/merge.json` | [`Rest\V1\Leads\ByLeadId\MergeJsonApi::postByLeadId()`](../src/Api/Rest/V1/Leads/ByLeadId/MergeJsonApi.php#L16) |
| Get Programs by Lead Id | GET | `/rest/v1/leads/{leadId}/programMembership.json` | [`Rest\V1\Leads\ByLeadId\ProgramMembershipJsonApi::getByLeadId()`](../src/Api/Rest/V1/Leads/ByLeadId/ProgramMembershipJsonApi.php#L16) |
| Get Smart Campaigns by Lead Id | GET | `/rest/v1/leads/{leadId}/smartCampaignMembership.json` | [`Rest\V1\Leads\ByLeadId\SmartCampaignMembershipJsonApi::getByLeadId()`](../src/Api/Rest/V1/Leads/ByLeadId/SmartCampaignMembershipJsonApi.php#L16) |
| Get Leads By List Id | GET | `/rest/v1/list/{listId}/leads.json` | [`Rest\V1\ListModel\ByListId\LeadsJsonApi::getByListId()`](../src/Api/Rest/V1/ListModel/ByListId/LeadsJsonApi.php#L16) |
| Get Lists | GET | `/rest/v1/lists.json` | [`Rest\V1\ListsJsonApi::get()`](../src/Api/Rest/V1/ListsJsonApi.php#L15) |
| Get List by Id | GET | `/rest/v1/lists/{listId}.json` | [`Rest\V1\Lists\ListIdJsonApi::get()`](../src/Api/Rest/V1/Lists/ListIdJsonApi.php#L15) |
| Remove from List | DELETE | `/rest/v1/lists/{listId}/leads.json` | [`Rest\V1\Lists\ByListId\LeadsJsonApi::deleteByListId()`](../src/Api/Rest/V1/Lists/ByListId/LeadsJsonApi.php#L16) |
| Get Leads By List Id | GET | `/rest/v1/lists/{listId}/leads.json` | [`Rest\V1\Lists\ByListId\LeadsJsonApi::getByListId()`](../src/Api/Rest/V1/Lists/ByListId/LeadsJsonApi.php#L35) |
| Add to List | POST | `/rest/v1/lists/{listId}/leads.json` | [`Rest\V1\Lists\ByListId\LeadsJsonApi::postByListId()`](../src/Api/Rest/V1/Lists/ByListId/LeadsJsonApi.php#L51) |
| Member of List | GET | `/rest/v1/lists/{listId}/leads/ismember.json` | [`Rest\V1\Lists\ByListId\Leads\IsmemberJsonApi::getByListId()`](../src/Api/Rest/V1/Lists/ByListId/Leads/IsmemberJsonApi.php#L16) |
| Get Named Account List Members | GET | `/rest/v1/namedAccountList/{id}/namedAccounts.json` | [`Rest\V1\NamedAccountList\ById\NamedAccountsJsonApi::getById()`](../src/Api/Rest/V1/NamedAccountList/ById/NamedAccountsJsonApi.php#L16) |
| Add Named Account List Members | POST | `/rest/v1/namedAccountList/{id}/namedAccounts.json` | [`Rest\V1\NamedAccountList\ById\NamedAccountsJsonApi::postById()`](../src/Api/Rest/V1/NamedAccountList/ById/NamedAccountsJsonApi.php#L32) |
| Remove Named Account List Members | POST | `/rest/v1/namedAccountList/{id}/namedAccounts/remove.json` | [`Rest\V1\NamedAccountList\ById\NamedAccounts\RemoveJsonApi::postById()`](../src/Api/Rest/V1/NamedAccountList/ById/NamedAccounts/RemoveJsonApi.php#L15) |
| Get Named Account Lists | GET | `/rest/v1/namedAccountLists.json` | [`Rest\V1\NamedAccountListsJsonApi::get()`](../src/Api/Rest/V1/NamedAccountListsJsonApi.php#L15) |
| Sync Named Account Lists | POST | `/rest/v1/namedAccountLists.json` | [`Rest\V1\NamedAccountListsJsonApi::post()`](../src/Api/Rest/V1/NamedAccountListsJsonApi.php#L29) |
| Delete Named Account Lists | POST | `/rest/v1/namedAccountLists/delete.json` | [`Rest\V1\NamedAccountLists\DeleteJsonApi::post()`](../src/Api/Rest/V1/NamedAccountLists/DeleteJsonApi.php#L14) |
| Get NamedAccounts | GET | `/rest/v1/namedaccounts.json` | [`Rest\V1\NamedaccountsJsonApi::get()`](../src/Api/Rest/V1/NamedaccountsJsonApi.php#L15) |
| Sync NamedAccounts | POST | `/rest/v1/namedaccounts.json` | [`Rest\V1\NamedaccountsJsonApi::post()`](../src/Api/Rest/V1/NamedaccountsJsonApi.php#L29) |
| Delete NamedAccounts | POST | `/rest/v1/namedaccounts/delete.json` | [`Rest\V1\Namedaccounts\DeleteJsonApi::post()`](../src/Api/Rest/V1/Namedaccounts/DeleteJsonApi.php#L14) |
| Describe NamedAccounts | GET | `/rest/v1/namedaccounts/describe.json` | [`Rest\V1\Namedaccounts\DescribeJsonApi::get()`](../src/Api/Rest/V1/Namedaccounts/DescribeJsonApi.php#L14) |
| Get Named Account Fields | GET | `/rest/v1/namedaccounts/schema/fields.json` | [`Rest\V1\Namedaccounts\Schema\FieldsJsonApi::get()`](../src/Api/Rest/V1/Namedaccounts/Schema/FieldsJsonApi.php#L15) |
| Get Named Account Field by Name | GET | `/rest/v1/namedaccounts/schema/fields/{fieldApiName}.json` | [`Rest\V1\Namedaccounts\Schema\Fields\FieldApiNameJsonApi::get()`](../src/Api/Rest/V1/Namedaccounts/Schema/Fields/FieldApiNameJsonApi.php#L15) |
| Get Opportunities | GET | `/rest/v1/opportunities.json` | [`Rest\V1\OpportunitiesJsonApi::get()`](../src/Api/Rest/V1/OpportunitiesJsonApi.php#L15) |
| Sync Opportunities | POST | `/rest/v1/opportunities.json` | [`Rest\V1\OpportunitiesJsonApi::post()`](../src/Api/Rest/V1/OpportunitiesJsonApi.php#L32) |
| Delete Opportunities | POST | `/rest/v1/opportunities/delete.json` | [`Rest\V1\Opportunities\DeleteJsonApi::post()`](../src/Api/Rest/V1/Opportunities/DeleteJsonApi.php#L14) |
| Describe Opportunity | GET | `/rest/v1/opportunities/describe.json` | [`Rest\V1\Opportunities\DescribeJsonApi::get()`](../src/Api/Rest/V1/Opportunities/DescribeJsonApi.php#L14) |
| Get Opportunity Roles | GET | `/rest/v1/opportunities/roles.json` | [`Rest\V1\Opportunities\RolesJsonApi::get()`](../src/Api/Rest/V1/Opportunities/RolesJsonApi.php#L15) |
| Sync Opportunity Roles | POST | `/rest/v1/opportunities/roles.json` | [`Rest\V1\Opportunities\RolesJsonApi::post()`](../src/Api/Rest/V1/Opportunities/RolesJsonApi.php#L32) |
| Delete Opportunity Roles | POST | `/rest/v1/opportunities/roles/delete.json` | [`Rest\V1\Opportunities\Roles\DeleteJsonApi::post()`](../src/Api/Rest/V1/Opportunities/Roles/DeleteJsonApi.php#L14) |
| Describe Opportunity Role | GET | `/rest/v1/opportunities/roles/describe.json` | [`Rest\V1\Opportunities\Roles\DescribeJsonApi::get()`](../src/Api/Rest/V1/Opportunities/Roles/DescribeJsonApi.php#L14) |
| Get Opportunity Fields | GET | `/rest/v1/opportunities/schema/fields.json` | [`Rest\V1\Opportunities\Schema\FieldsJsonApi::get()`](../src/Api/Rest/V1/Opportunities/Schema/FieldsJsonApi.php#L15) |
| Get Opportunity Field by Name | GET | `/rest/v1/opportunities/schema/fields/{fieldApiName}.json` | [`Rest\V1\Opportunities\Schema\Fields\FieldApiNameJsonApi::get()`](../src/Api/Rest/V1/Opportunities/Schema/Fields/FieldApiNameJsonApi.php#L15) |
| Describe Program Member | GET | `/rest/v1/program/members/describe.json` | [`Rest\V1\Program\Members\DescribeJsonApi::get()`](../src/Api/Rest/V1/Program/Members/DescribeJsonApi.php#L14) |
| Describe Program Member | GET | `/rest/v1/programs/members/describe.json` | [`Rest\V1\Programs\Members\DescribeJsonApi::get()`](../src/Api/Rest/V1/Programs/Members/DescribeJsonApi.php#L14) |
| Get Program Member Fields | GET | `/rest/v1/programs/members/schema/fields.json` | [`Rest\V1\Programs\Members\Schema\FieldsJsonApi::get()`](../src/Api/Rest/V1/Programs/Members/Schema/FieldsJsonApi.php#L15) |
| Create Program Member Fields | POST | `/rest/v1/programs/members/schema/fields.json` | [`Rest\V1\Programs\Members\Schema\FieldsJsonApi::post()`](../src/Api/Rest/V1/Programs/Members/Schema/FieldsJsonApi.php#L29) |
| Get Program Member Field by Name | GET | `/rest/v1/programs/members/schema/fields/{fieldApiName}.json` | [`Rest\V1\Programs\Members\Schema\Fields\FieldApiNameJsonApi::get()`](../src/Api/Rest/V1/Programs/Members/Schema/Fields/FieldApiNameJsonApi.php#L15) |
| Update Program Member Field | POST | `/rest/v1/programs/members/schema/fields/{fieldApiName}.json` | [`Rest\V1\Programs\Members\Schema\Fields\FieldApiNameJsonApi::post()`](../src/Api/Rest/V1/Programs/Members/Schema/Fields/FieldApiNameJsonApi.php#L29) |
| Get Program Members | GET | `/rest/v1/programs/{programId}/members.json` | [`Rest\V1\Programs\ByProgramId\MembersJsonApi::getByProgramId()`](../src/Api/Rest/V1/Programs/ByProgramId/MembersJsonApi.php#L16) |
| Sync Program Member Data | POST | `/rest/v1/programs/{programId}/members.json` | [`Rest\V1\Programs\ByProgramId\MembersJsonApi::postByProgramId()`](../src/Api/Rest/V1/Programs/ByProgramId/MembersJsonApi.php#L32) |
| Delete Program Members | POST | `/rest/v1/programs/{programId}/members/delete.json` | [`Rest\V1\Programs\ByProgramId\Members\DeleteJsonApi::postByProgramId()`](../src/Api/Rest/V1/Programs/ByProgramId/Members/DeleteJsonApi.php#L15) |
| Sync Program Member Status | POST | `/rest/v1/programs/{programId}/members/status.json` | [`Rest\V1\Programs\ByProgramId\Members\StatusJsonApi::postByProgramId()`](../src/Api/Rest/V1/Programs/ByProgramId/Members/StatusJsonApi.php#L15) |
| Get SalesPersons | GET | `/rest/v1/salespersons.json` | [`Rest\V1\SalespersonsJsonApi::get()`](../src/Api/Rest/V1/SalespersonsJsonApi.php#L15) |
| Sync SalesPersons | POST | `/rest/v1/salespersons.json` | [`Rest\V1\SalespersonsJsonApi::post()`](../src/Api/Rest/V1/SalespersonsJsonApi.php#L29) |
| Delete SalesPersons | POST | `/rest/v1/salespersons/delete.json` | [`Rest\V1\Salespersons\DeleteJsonApi::post()`](../src/Api/Rest/V1/Salespersons/DeleteJsonApi.php#L14) |
| Describe SalesPersons | GET | `/rest/v1/salespersons/describe.json` | [`Rest\V1\Salespersons\DescribeJsonApi::get()`](../src/Api/Rest/V1/Salespersons/DescribeJsonApi.php#L14) |
| Get Daily Errors | GET | `/rest/v1/stats/errors.json` | [`Rest\V1\Stats\ErrorsJsonApi::get()`](../src/Api/Rest/V1/Stats/ErrorsJsonApi.php#L14) |
| Get Weekly Errors | GET | `/rest/v1/stats/errors/last7days.json` | [`Rest\V1\Stats\Errors\Last7daysJsonApi::get()`](../src/Api/Rest/V1/Stats/Errors/Last7daysJsonApi.php#L14) |
| Get Daily Usage | GET | `/rest/v1/stats/usage.json` | [`Rest\V1\Stats\UsageJsonApi::get()`](../src/Api/Rest/V1/Stats/UsageJsonApi.php#L14) |
| Get Weekly Usage | GET | `/rest/v1/stats/usage/last7days.json` | [`Rest\V1\Stats\Usage\Last7daysJsonApi::get()`](../src/Api/Rest/V1/Stats/Usage/Last7daysJsonApi.php#L14) |
| Get Users | GET | `/userservice/management/v1/users/allusers.json` | [`Userservice\Management\V1\Users\AllusersJsonApi::get()`](../src/Api/Userservice/Management/V1/Users/AllusersJsonApi.php#L15) |
| Invite User | POST | `/userservice/management/v1/users/invite.json` | [`Userservice\Management\V1\Users\InviteJsonApi::post()`](../src/Api/Userservice/Management/V1/Users/InviteJsonApi.php#L13) |
| Get Roles | GET | `/userservice/management/v1/users/roles.json` | [`Userservice\Management\V1\Users\RolesJsonApi::get()`](../src/Api/Userservice/Management/V1/Users/RolesJsonApi.php#L14) |
| Get Workspaces | GET | `/userservice/management/v1/users/workspaces.json` | [`Userservice\Management\V1\Users\WorkspacesJsonApi::get()`](../src/Api/Userservice/Management/V1/Users/WorkspacesJsonApi.php#L14) |
| Delete User | POST | `/userservice/management/v1/users/{userid}/delete.json` | [`Userservice\Management\V1\Users\ByUserid\DeleteJsonApi::postByUserid()`](../src/Api/Userservice/Management/V1/Users/ByUserid/DeleteJsonApi.php#L13) |
| Get Invited User by Id | GET | `/userservice/management/v1/users/{userid}/invite.json` | [`Userservice\Management\V1\Users\ByUserid\InviteJsonApi::getByUserid()`](../src/Api/Userservice/Management/V1/Users/ByUserid/InviteJsonApi.php#L15) |
| Delete Invited User | POST | `/userservice/management/v1/users/{userid}/invite/delete.json` | [`Userservice\Management\V1\Users\ByUserid\Invite\DeleteJsonApi::postByUserid()`](../src/Api/Userservice/Management/V1/Users/ByUserid/Invite/DeleteJsonApi.php#L13) |
| Get Roles and Workspaces by Id | GET | `/userservice/management/v1/users/{userid}/roles.json` | [`Userservice\Management\V1\Users\ByUserid\RolesJsonApi::getByUserid()`](../src/Api/Userservice/Management/V1/Users/ByUserid/RolesJsonApi.php#L15) |
| Add Roles | POST | `/userservice/management/v1/users/{userid}/roles/create.json` | [`Userservice\Management\V1\Users\ByUserid\Roles\CreateJsonApi::postByUserid()`](../src/Api/Userservice/Management/V1/Users/ByUserid/Roles/CreateJsonApi.php#L15) |
| Delete Roles | POST | `/userservice/management/v1/users/{userid}/roles/delete.json` | [`Userservice\Management\V1\Users\ByUserid\Roles\DeleteJsonApi::postByUserid()`](../src/Api/Userservice/Management/V1/Users/ByUserid/Roles/DeleteJsonApi.php#L16) |
| Update User Attributes | POST | `/userservice/management/v1/users/{userid}/update.json` | [`Userservice\Management\V1\Users\ByUserid\UpdateJsonApi::postByUserid()`](../src/Api/Userservice/Management/V1/Users/ByUserid/UpdateJsonApi.php#L14) |
| Get User by Id | GET | `/userservice/management/v1/users/{userid}/user.json` | [`Userservice\Management\V1\Users\ByUserid\UserJsonApi::getByUserid()`](../src/Api/Userservice/Management/V1/Users/ByUserid/UserJsonApi.php#L15) |
