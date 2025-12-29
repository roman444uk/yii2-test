<?php

namespace app\services\export\core;

class EntityExportConfig
{
    /**
     * @var array
     */
    public $headers;

    /**
     * @var integer
     */
    public $batchSize;

    /**
     * @var array
     */
    public $prepareRowHelper;
}