<?php
declare(strict_types=1);

namespace MarketoSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class DataDTO extends DTO
{
    public HtmlDataDTO $html;

    public TextDataDTO $text;
}
