<?php

declare(strict_types=1);

namespace MarketoSDK\Enums;

/**
 * Used by:
 * - Rest.Asset.V2.Email.Post.Header.X-app-type
 * - Rest.Asset.V2.Email.CloneResource.Post.Header.X-app-type
 * - Rest.Asset.V2.Email.Filter.Get.Header.X-app-type
 * - Rest.Asset.V2.Email.State.Transition.Post.Header.X-app-type
 * - Rest.Asset.V2.Email.Usedby.Post.Header.X-app-type
 * - Rest.Asset.V2.Email.ById.Get.Header.X-app-type
 * - Rest.Asset.V2.Email.ById.Delete.Post.Header.X-app-type
 * - Rest.Asset.V2.Email.ById.Update.Post.Header.X-app-type
 * - Rest.Asset.V2.Emailtemplate.Post.Header.X-app-type
 * - Rest.Asset.V2.Emailtemplate.CloneResource.Post.Header.X-app-type
 * - Rest.Asset.V2.Emailtemplate.Filter.Get.Header.X-app-type
 * - Rest.Asset.V2.Emailtemplate.State.Transition.Post.Header.X-app-type
 * - and 12 more
 */
enum XAppTypeEnum: string
{
    case Marketo = 'marketo';
}
