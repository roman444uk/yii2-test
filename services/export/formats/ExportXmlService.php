<?php

namespace app\services\export\formats;

use app\services\export\core\EntityExportConfig;
use app\services\export\core\FormatExportService;
use yii\db\Query;

class ExportXmlService extends FormatExportService
{
    public function process(Query $query, EntityExportConfig $config): callable
    {
        return function () use ($query, $config) {
            // @todo
        };
    }
}