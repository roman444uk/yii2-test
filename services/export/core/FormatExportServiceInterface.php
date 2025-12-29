<?php

namespace app\services\export\core;

use yii\db\Query;

interface FormatExportServiceInterface
{
    public function process(Query $query, EntityExportConfig $config): callable;
}