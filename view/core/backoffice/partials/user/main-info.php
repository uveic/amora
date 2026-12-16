<?php

use Amora\Core\Entity\Response\HtmlResponseDataAdmin;
use Amora\Core\Module\User\Value\UserRole;
use Amora\Core\Util\Helper\UserHtmlGenerator;
use Amora\Core\Util\UrlBuilderUtil;

/** @var HtmlResponseDataAdmin $responseData */

if (!$responseData->user) {
    return;
}

?>
        <div class="block-padding block-border">
          <div class="card-info-item">
            <span class="title"><?=$responseData->getLocalValue('globalStatus')?>:</span>
            <span class="value gap-1">
<?php if ($responseData->user->id === $responseData->request->session->user->id) {
    echo '              ' .
        UserHtmlGenerator::generateUserStatusHtml(
            status: $responseData->user->status,
            language: $responseData->siteLanguage,
        ) . PHP_EOL;
} else {
    echo '              ' .
        UserHtmlGenerator::generateDynamicUserStatusHtml(
                user: $responseData->user,
                language: $responseData->siteLanguage,
        ) . PHP_EOL;
} ?>
            </span>
          </div>
          <div class="card-info-item">
            <span class="title"><?=$responseData->getLocalValue('globalRole')?>:</span>
            <span class="value">
<?php if ($responseData->user->id === $responseData->request->session->user->id && $responseData->user->role === UserRole::Admin) {
    echo '                ' . $responseData->user->role->asHtml($responseData->siteLanguage) . PHP_EOL;
} else {
    echo UserHtmlGenerator::generateDynamicUserRoleHtml(
        user: $responseData->user,
        language: $responseData->siteLanguage,
        indentation: '                ',
    );
}

?>
            </span>
          </div>
          <div class="card-info-item">
            <span class="title"><?=$responseData->getLocalValue('globalName')?>:</span>
            <span class="value"><?=$responseData->user->name?></span>
          </div>
          <div class="card-info-item">
            <span class="title"><?=$responseData->getLocalValue('globalEmail')?>:</span>
            <span class="value"><?=$responseData->user->email?></span>
          </div>
<?php if ($responseData->user->changeEmailAddressTo) { ?>
          <div class="card-info-item">
            <span class="title"><?=$responseData->getLocalValue('formNewEmailVerificationPending')?>:</span>
            <span class="value"><?=$responseData->user->changeEmailAddressTo?></span>
          </div>
<?php }
if (!$responseData->user->isVerified() && $responseData->user->journeyStatus->getVerificationType()) { ?>
          <div class="card-info-item">
            <span class="title"></span>
            <span class="value gap-1">
              <span><?=$responseData->user->journeyStatus->asHtml($responseData->siteLanguage)?></span>
              <a href="#" class="send-verification-email-js no-loader" data-user-id="<?=$responseData->user->id?>" data-verification-type-id="<?=$responseData->user->journeyStatus->getVerificationType()?->value?>"><?=$responseData->getLocalValue('formUserSendEmailAgain')?></a>
            </span>
          </div>
<?php } ?>
          <div class="card-info-item">
            <span class="title"></span>
            <span class="value">
              <a href="<?=UrlBuilderUtil::buildBackofficeMailsUrl(
                  language: $responseData->siteLanguage,
                  userId: $responseData->user->id,
              )?>"><?=$responseData->getLocalValue('formUserViewSentEmails')?></a>
            </span>
          </div>
          <div class="card-info-item">
            <span class="title"></span>
            <span class="value">
              <a href="<?=UrlBuilderUtil::buildBackofficeAnalyticsForUserUrl(
                  language: $responseData->siteLanguage,
                  userId: $responseData->user->id,
              )?>"><?=$responseData->getLocalValue('formUserViewAnalyticsEvents')?></a>
            </span>
          </div>
        </div>
