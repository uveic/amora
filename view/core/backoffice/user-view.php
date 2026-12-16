<?php

use Amora\Core\Entity\Response\HtmlResponseDataAdmin;
use Amora\Core\Module\User\Model\Session;
use Amora\Core\Util\UrlBuilderUtil;
use Amora\Core\Value\CoreIcons;

/** @var HtmlResponseDataAdmin $responseData */

if (!$responseData->user) {
    return;
}

$this->layout('base', ['responseData' => $responseData]);

$activeSessions = [];
$lastVisitAt = null;
$expiredSessionsCount = 0;

/** @var Session $session */
foreach ($responseData->sessions as $session) {
    if ($session->isExpired()) {
        $expiredSessionsCount++;
    } else {
        $activeSessions[] = $session;
        if (!$lastVisitAt || $lastVisitAt < $session->lastVisitedAt) {
            $lastVisitAt = $session->lastVisitedAt;
        }
    }
}

?>
  <main>
    <div class="page-header">
      <span class="icon-one-line width-10-grow"><?=CoreIcons::USER?>
        <span class="ellipsis"><?=$responseData->user->getNameOrEmail()?></span>
      </span>
      <div class="links small-screen-hidden">
        <a href="<?=UrlBuilderUtil::buildBackofficeUserEditUrl(
            language: $responseData->siteLanguage,
            userId:  $responseData->user->id,
        )?>"><?=CoreIcons::EDIT?></a>
        <a href="<?=UrlBuilderUtil::buildBackofficeUserListUrl(
            language: $responseData->siteLanguage,
        )?>"><?=CoreIcons::LIST_BULLETS?></a>
      </div>
    </div>

    <div class="backoffice-wrapper" data-user-id="<?=$responseData->user->id?>">
      <div class="block-outer">
<?php $this->insert('../../core/backoffice/partials/user/main-info', ['responseData' => $responseData]); ?>
      </div>

      <div class="block-outer">
<?php
$this->insert('../../core/backoffice/partials/user/session-info', [
    'responseData' => $responseData,
    'lastVisitAt' => $lastVisitAt,
    'expiredSessionsCount' => $expiredSessionsCount,
]);
$this->insert('../../core/backoffice/partials/user/active-sessions', [
    'responseData' => $responseData,
    'activeSessions' => $activeSessions,
]);
?>
      </div>
    </div>
  </main>
  <script type="module" src="/js/authorised.js?v=000"></script>
