<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \MarketoSDK\Collections\EmailTemplateFilterResultItems;
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class EmailTemplateFilterResult extends DTO
{
    #[Format('int32')]
    public int $currentPage;

    #[Format('int32')]
    public int $pageSize;

    #[Format('int32')]
    public int $totalItems;

    public EmailTemplateFilterResultItems $items;
}
