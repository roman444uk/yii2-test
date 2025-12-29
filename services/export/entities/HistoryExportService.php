<?php

namespace app\services\export\entities;

use app\models\export\HistoryExportHelper;
use app\models\search\HistorySearch;
use app\services\export\core\EntityExportService;

class HistoryExportService extends EntityExportService
{
    public function process(array $params): callable
    {
        $query = (new HistorySearch())->searchRaw($params);

        return $this->formatExportService->process($query, HistoryExportHelper::config($this->exportType));
    }
}