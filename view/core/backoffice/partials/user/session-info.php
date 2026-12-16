<?php

use Amora\Core\Entity\Response\HtmlResponseDataAdmin;
use Amora\Core\Util\DateUtil;

/** @var HtmlResponseDataAdmin $responseData */

if (!$responseData->user) {
    return;
}

$lastVisitAt = $lastVisitAt ?? null;
$expiredSessionsCount = $expiredSessionsCount ?? 0;

?>
        <div class="block-padding block-border">
          <div class="card-info-item">
            <span class="title"><?=$responseData->getLocalValue('formUserLastVisit')?>:</span>
            <span class="value" title="<?=$lastVisitAt ? DateUtil::formatDateShort(date: $lastVisitAt) : ''?>">
              <?=$lastVisitAt ? DateUtil::getElapsedTimeString(
                  from: $lastVisitAt,
                  includePrefixAndOrSuffix: true,
                  language: $responseData->siteLanguage,
              ) : '-'?>
            </span>
          </div>

          <div class="card-info-item">
            <span class="title"><?=$responseData->getLocalValue('formUserExpiredSessions')?>:</span>
            <span class="value"><?=$expiredSessionsCount?></span>
          </div>

          <div class="card-info-item">
            <span class="title"><?=$responseData->getLocalValue('globalCreated')?>:</span>
            <span class="value"><?=DateUtil::formatDate(
                date: $responseData->user->createdAt,
                lang: $responseData->siteLanguage,
                includeTime: true,
            )?></span>
          </div>

          <div class="card-info-item">
            <span class="title"><?=$responseData->getLocalValue('globalUpdated')?>:</span>
            <span class="value"><?=DateUtil::formatDate(
                date: $responseData->user->updatedAt,
                lang: $responseData->siteLanguage,
                includeTime: true,
            )?></span>
          </div>

          <div class="card-info-item">
            <span class="title"><?=$responseData->getLocalValue('globalLanguage')?>:</span>
            <span class="value"><?=$responseData->user->language->getName()?></span>
          </div>
          <div class="card-info-item">
            <span class="title"><?=$responseData->getLocalValue('globalTimezone')?>:</span>
            <span class="value"><?=$responseData->user->timezone->getName()?></span>
          </div>
          <div class="card-info-item">
            <span class="title"><?=$responseData->getLocalValue('globalBio')?></span>
            <span class="value"><?=$responseData->user->bio ?: '-'?></span>
          </div>
        </div>
