#!/usr/bin/env php
<?php

namespace Amora\Core\Bin;

use Amora\Core\Entity\Response\Feedback;
use Amora\Core\Module\Analytics\AnalyticsCore;
use Throwable;
use Amora\Core\Core;

// change working directory
chdir(__DIR__);

require_once '../../Core.php';

try {
    Core::initiate(dirname(__DIR__, 3));
} catch (Throwable $t) {
    echo 'Error initiating application: ' . $t->getMessage() . ' ## Aborting...';
    exit;
}

$logger = AnalyticsCore::getDefaultLogger();
$analyticsDataLayer = AnalyticsCore::getAnalyticsDataLayer();

$analyticsDatabaseName = $analyticsDataLayer->db->fetchColumn('SELECT DATABASE();');
if (!$analyticsDatabaseName) {
    $logger->logError('Analytics database name not found. Aborting...');
    exit;
}

$coreDatabaseName = str_replace('_analytics', '_core', $analyticsDatabaseName);
if (!$coreDatabaseName) {
    $logger->logError('Core database name not found. Aborting...');
    exit;
}

$eventsRaw = $analyticsDataLayer->db->fetchAll(
    '
        SELECT
            er.id,
            er.user_id,
            s.id AS session_id,
            er.ip
        FROM ' . $analyticsDatabaseName . '.event_raw AS er
            INNER JOIN ' . $coreDatabaseName . '.core_session AS s ON s.sid = er.session_id
            INNER JOIN ' . $analyticsDatabaseName . '.event_processed AS ep ON ep.raw_id = er.id
        WHERE er.user_id IS NOT NULL
        ORDER BY er.id ASC
        LIMIT 25000
    ',
);

$logger->logInfo('Processing ' . count($eventsRaw) . ' events...');

foreach ($eventsRaw as $event) {
    $analyticsDataLayer->db->withTransaction(
        function () use (&$analyticsDataLayer, &$event) {
            $analyticsDataLayer->db->execute(
                '
                    INSERT INTO event_processed_user
                    SET raw_id = :rawId,
                        user_id = :userId,
                        session_id = :sessionId,
                        ip = :ip
                ',
                [
                    ':rawId' => $event['id'],
                    ':userId' => $event['user_id'],
                    ':sessionId' => $event['session_id'],
                    ':ip' => $event['ip'],
                ]
            );

            return new Feedback(true);
        }
    );
}

$analyticsDataLayer->db->execute(
    '
        DELETE er
        FROM event_raw AS er
        INNER JOIN event_processed_user AS epu ON epu.raw_id = er.id
        WHERE 1
    ',
);

$logger->logInfo('Done');
