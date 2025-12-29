<?php

namespace app\services\export\core;

use app\services\export\formats\ExportCsvService;
use app\services\export\formats\ExportXmlService;
use yii\web\NotFoundHttpException;

class FormatExportServiceFactory
{
    public static function create(string $exportType): FormatExportServiceInterface
    {
        switch ($exportType) {
            case FormatExportService::TYPE_CSV:
                return new ExportCsvService();
            case FormatExportService::TYPE_XML:
                return new ExportXmlService();
        }

        throw new NotFoundHttpException();
    }
}