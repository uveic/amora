<?php

use Amora\Core\Entity\Response\HtmlResponseDataAdmin;
use Amora\Core\Module\User\Model\Session;
use Amora\Core\Util\DateUtil;

/** @var HtmlResponseDataAdmin $responseData */

if (!$responseData->user) {
    return;
}

$activeSessions = $activeSessions ?? [];

if (!$activeSessions) {
    return;
}

?>
        <div class="block-padding block-border">
          <div class="block-title no-padding"><?=$responseData->getLocalValue('formUserActiveSessions')?></div>
<?php
    /** @var Session $session */
    foreach ($activeSessions as $session) {
?>
          <div class="card-info-item gap-025 width-100">
            <div class="two-columns width-100">
              <span><?=$session->browserAndPlatform?></span>
              <span><?=$session->ip?></span>
            </div>
            <div class="font-weight-300">
              Created <span title="<?=DateUtil::formatDateShort($session->createdAt)?>">
                <?=DateUtil::getElapsedTimeString(
                    from: $session->createdAt,
                    includePrefixAndOrSuffix: true,
                    language: $responseData->siteLanguage,
                )?></span>, last access
              <span title="<?=DateUtil::formatDateShort($session->lastVisitedAt)?>">
                <?=DateUtil::getElapsedTimeString(
                    from: $session->lastVisitedAt,
                    includePrefixAndOrSuffix: true,
                    language: $responseData->siteLanguage,
                )?></span>.
            </div>
          </div>
<?php } ?>
        </div>
