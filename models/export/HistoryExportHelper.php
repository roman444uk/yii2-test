<?php

namespace app\models\export;

use app\models\History;
use app\services\export\core\EntityExportConfig;
use app\widgets\HistoryList\helpers\HistoryListHelper;
use Yii;

class HistoryExportHelper
{
    public static function config(string $exportType): EntityExportConfig
    {
        $config = new EntityExportConfig();
        $config->headers = [
            Yii::t('app', 'Date'),
            Yii::t('app', 'User'),
            Yii::t('app', 'Type'),
            Yii::t('app', 'Event'),
            Yii::t('app', 'Message'),
        ];
        $config->batchSize = 1000;
        $config->prepareRowHelper = [self::class, 'prepareRow' . ucfirst($exportType)];

        return $config;
    }

    public static function prepareRowCsv(array $row): array
    {
        $row['eventText'] = History::getEventTextByEvent($row['event']);

        $detail = $row['detail'] ? json_decode($row['detail'], true) : [];

        return [
            $row['ins_ts'],
            isset($row['username']) ?? Yii::t('app', 'System'),
            $row['object'],
            $row['eventText'],
            HistoryListHelper::getExportBodyByModel($row, $detail),
        ];
    }

    public static function prepareRowXml(array $row): array
    {
        return [
            // @todo XML export preparation
        ];
    }
}