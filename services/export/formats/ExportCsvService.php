<?php

namespace app\services\export\formats;

use app\services\export\core\EntityExportConfig;
use app\services\export\core\FormatExportService;
use yii\db\Query;

class ExportCsvService extends FormatExportService
{
    public function process(Query $query, EntityExportConfig $config): callable
    {
        return function () use ($query, $config) {
            $out = fopen('php://output', 'w');

            fputcsv($out, $config->headers);

            foreach ($query->batch(1000) as $rows) {
                foreach ($rows as $row) {
                    $class = $config->prepareRowHelper[0];
                    $method = $config->prepareRowHelper[1];

                    fputcsv($out, $class::$method($row));
                }

                fflush($out);
            }

            fclose($out);

            return [];
        };
    }
}