<?php
declare(strict_types=1);

namespace MarketoSDK\Enums;

enum JsonNodeNodeType: string
{
    case ARRAYModel = 'ARRAY';
    case BINARY = 'BINARY';
    case BOOLEAN = 'BOOLEAN';
    case MISSING = 'MISSING';
    case NULLModel = 'NULL';
    case NUMBER = 'NUMBER';
    case OBJECTModel = 'OBJECT';
    case POJO = 'POJO';
    case STRINGModel = 'STRING';
}
