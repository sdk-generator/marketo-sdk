<?php

declare(strict_types=1);

namespace MarketoSDK\Resources\Bulk\V1\Program\Members\Export\ByExportId;

final class FileJson extends \MarketoSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/bulk/v1/program/members/export/{exportId}/file.json',
        'responseType' => '\\MarketoSDK\\DTOs\\ObservableOfInputStreamRangeContent',
    ];

    /**
     * Get Export Program Member File
     *
     * Returns the file content of an export job. The export job must be in "Completed" state. Use Get Export Program Member Job Status endpoint to retrieve status of export job. Required Permissions: Read-Only Lead<br><br>The file format is specified by calling the Create Export Program Member Job endpoint. The following is an example of the default file format ("CSV").<br><br><code>firstName,lastName,email</code><br><code>Marvin,Gaye,marvin.gaye&#64;motown.com</code>
     */
    public function get(string $exportId, ?\MarketoSDK\Headers\Bulk\V1\Program\Members\Export\ByExportId\FileJson\Get $headers = null): \MarketoSDK\DTOs\ObservableOfInputStreamRangeContent
    {
        /** @var \MarketoSDK\DTOs\ObservableOfInputStreamRangeContent $result */
        $result = $this->executeInputs(self::operation(self::GET), path: ['exportId' => $exportId], headers: $headers);
        return $result;
    }
}
