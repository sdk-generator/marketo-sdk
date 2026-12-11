<?php

declare(strict_types=1);

namespace MarketoSDK\Enums\FolderType;

/**
 * Type of folder. 'Folder' or 'Program'
 *
 * Used by:
 * - CreateTokenRequest.FolderType
 * - DeleteTokenRequest.FolderType
 * - Folder.Type
 * - SnippetFolder.Type
 * - UpdateFolderRequest.Type
 * - Rest.Asset.V1.Folder.IdJson.Get.Query.Type
 * - Rest.Asset.V1.Folder.ById.ContentJson.Get.Query.Type
 * - Rest.Asset.V1.Folder.ById.DeleteJson.Post.Type
 * - Rest.Asset.V1.Folder.ById.TokensJson.Get.Query.FolderType
 * - Rest.Asset.V2.Email.Filter.Get.Query.FolderType
 * - Rest.Asset.V2.Emailtemplate.Filter.Get.Query.FolderType
 * - Rest.Asset.V2.Fragment.Filter.Get.Query.FolderType
 */
enum TokenRequestEnum: string
{
    case Folder = 'Folder';
    case Program = 'Program';
}
