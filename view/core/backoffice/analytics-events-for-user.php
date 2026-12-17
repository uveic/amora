<?php

use Amora\Core\Core;
use Amora\Core\Entity\Response\HtmlResponseDataAnalytics;
use Amora\Core\Module\Analytics\Model\EventProcessedDenormalised;
use Amora\Core\Util\DateUtil;
use Amora\Core\Value\CoreIcons;

/** @var HtmlResponseDataAnalytics $responseData */

$this->layout('base', ['responseData' => $responseData]);

if (!$responseData->user) {
    return '';
}

?>
  <main>
<?php $this->insert('partials/user/filter', ['responseData' => $responseData]); ?>
    <div class="page-header">
      <span class="icon-one-line width-10-grow"><?=CoreIcons::USER . $responseData->user->getNameOrEmail()?></span>
      <div class="links"></div>
    </div>
    <div class="backoffice-wrapper">
      <div class="table table-analytics">
<?php
$previousCreatedAt = null;
/** @var EventProcessedDenormalised $event */
foreach ($responseData->events as $event) {
    $diffSeconds = $previousCreatedAt ? $previousCreatedAt->getTimestamp() - $event->createdAt->getTimestamp() : 0;
    if ($diffSeconds > 120) {
        echo '        <div class="flex-start flex-justify-center flex-align-center m-t-2 m-b-1 analytics-separator">' .
            PHP_EOL;
        echo '        <div class="line-separator"></div>' . PHP_EOL;
        echo '        <div>' . DateUtil::getElapsedTimeString(
            from: $previousCreatedAt,
            to: $event->createdAt,
            language: $responseData->siteLanguage,
        ) . '</div>' . PHP_EOL;
        echo '        <div class="line-separator"></div>' . PHP_EOL;
        echo '        </div>' . PHP_EOL;
    }

    $isApiUrl = str_starts_with($event->url, 'api/') ||
        str_starts_with($event->url, 'papi/') ||
        str_starts_with($event->url, 'back/');
?>
        <div class="table-row space-between">
          <div class="flex-start">
            <div class="table-item"><?=DateUtil::formatDateShort($event->createdAt)?></div>
            <div><?=$event->platform . ', ' . $event->browser?></div>
          </div>

          <span class="word-break"><?=$isApiUrl ? ('/' . $event->url) :
                '<a href="' . Core::getConfig()->baseUrl . $event->url . '">/' . $event->url . '</a>'?></span>
        </div>
<?php
    $previousCreatedAt = $event->createdAt;
}
?>
      </div>
    </div>
  </main>
