<?php

namespace app\services\export\core;

abstract class FormatExportService implements FormatExportServiceInterface
{
    const TYPE_CSV = 'csv';
    const TYPE_XML = 'xml';
}