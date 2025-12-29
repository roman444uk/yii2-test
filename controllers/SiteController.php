<?php

namespace app\controllers;

use app\services\export\entities\HistoryExportService;
use Yii;
use yii\base\Model;
use yii\web\Controller;
use yii\web\Response;

class SiteController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function actions()
    {
        return [
            'error' => [
                'class' => 'yii\web\ErrorAction',
            ]
        ];
    }

    /**
     * Displays homepage.
     *
     * @return string
     */
    public function actionIndex()
    {
        return $this->render('index');
    }

    /**
     * @param string $exportType
     * @return \yii\web\Response
     * @throws \yii\web\NotFoundHttpException
     */
    public function actionExport(string $exportType)
    {
        $historyExportService = new HistoryExportService($exportType);

        Yii::$app->response->format = Response::FORMAT_RAW;
        Yii::$app->response->headers->set(
            'Content-Disposition',
            'attachment; filename="' . $historyExportService->generateFileName() . '"'
        );

        Yii::$app->response->stream = $historyExportService->process(Yii::$app->request->queryParams);

        return Yii::$app->response;
    }
}
