<?php

namespace app\widgets\HistoryList\helpers;

use app\models\Call;
use app\models\Customer;
use app\models\History;

class HistoryListHelper
{
    public static function getBodyByModel(History $model)
    {
        switch ($model->event) {
            case History::EVENT_CREATED_TASK:
            case History::EVENT_COMPLETED_TASK:
            case History::EVENT_UPDATED_TASK:
                $task = $model->object_payload;
                return "$model->eventText: " . ($task['title'] ?? '');
            case History::EVENT_INCOMING_SMS:
            case History::EVENT_OUTGOING_SMS:
                return $model->object_payload['message'] ? $model->object_payload['message'] : '';
            case History::EVENT_OUTGOING_FAX:
            case History::EVENT_INCOMING_FAX:
                return $model->eventText;
            case History::EVENT_CUSTOMER_CHANGE_TYPE:
                return "$model->eventText " .
                    (Customer::getTypeTextByType($model->getDetailOldValue('type')) ?? "not set") . ' to ' .
                    (Customer::getTypeTextByType($model->getDetailNewValue('type')) ?? "not set");
            case History::EVENT_CUSTOMER_CHANGE_QUALITY:
                return "$model->eventText " .
                    (Customer::getQualityTextByQuality($model->getDetailOldValue('quality')) ?? "not set") . ' to ' .
                    (Customer::getQualityTextByQuality($model->getDetailNewValue('quality')) ?? "not set");
            case History::EVENT_INCOMING_CALL:
            case History::EVENT_OUTGOING_CALL:
                /** @var Call $call */
                $call = $model->object_payload;
                return ($call ? Call::totalStatusText($call['status'], $call['direction'])
                    . (Call::totalDisposition(false, $call['comment']) ? " <span class='text-grey'>"
                        . Call::totalDisposition(false, $call['comment']) . "</span>" : "") : '<i>Deleted</i> ');
            default:
                return $model->eventText;
        }
    }


    public static function getExportBodyByModel(array $model, array $detail)
    {
        switch ($model['event']) {
            case History::EVENT_CREATED_TASK:
            case History::EVENT_COMPLETED_TASK:
            case History::EVENT_UPDATED_TASK:
                return $model['eventText'] . ": " . ($model['payload_title'] ?? '');
            case History::EVENT_INCOMING_SMS:
            case History::EVENT_OUTGOING_SMS:
                return $model['payload_message'];
            case History::EVENT_OUTGOING_FAX:
            case History::EVENT_INCOMING_FAX:
            case History::EVENT_CUSTOMER_CHANGE_TYPE:
            case History::EVENT_CUSTOMER_CHANGE_QUALITY:
            case History::EVENT_INCOMING_CALL:
            case History::EVENT_OUTGOING_CALL:
                return $model['eventText'];
            default:
                return $model['eventText'];
        }
    }
}