<?php

namespace app\services\export\core;

use yii\web\NotFoundHttpException;

abstract class EntityExportService
{
    /**
     * @var string
     */
    protected $exportType;

    /**
     * @var FormatExportServiceInterface
     */
    protected $formatExportService;

    public function __construct(string $exportType)
    {
        $this->exportType = strtolower($exportType);
        $this->formatExportService = FormatExportServiceFactory::create($this->exportType);
    }

    public function generateFileName(): string
    {
        switch ($this->exportType) {
            case FormatExportService::TYPE_CSV:
                return 'history-' . time() . '.csv';
            case FormatExportService::TYPE_XML:
                return 'history-' . time() . '.xml';
        }

        throw new NotFoundHttpException();
    }
}