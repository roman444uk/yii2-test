<?php

namespace app\models;

use app\models\traits\ObjectRelationsTrait;
use Yii;
use yii\db\ActiveQuery;
use yii\db\ActiveRecord;

/**
 * This is the model class for table "{{%call}}".
 *
 * @property integer $id
 * @property string $ins_ts
 * @property integer $direction
 * @property integer $user_id
 * @property integer $customer_id
 * @property integer $status
 * @property string $phone_from
 * @property string $phone_to
 * @property string $comment
 *
 * -- magic properties
 * @property string $statusText
 * @property string $directionText
 * @property string $totalStatusText
 * @property string $totalDisposition
 * @property string $durationText
 * @property string $fullDirectionText
 * @property string $client_phone
 *
 * @property Customer $customer
 * @property User $user
 */
class Call extends ActiveRecord
{
    use ObjectRelationsTrait;

    const STATUS_NO_ANSWERED = 0;
    const STATUS_ANSWERED = 1;

    const DIRECTION_INCOMING = 0;
    const DIRECTION_OUTGOING = 1;

    public $duration = 720;

    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return '{{%call}}';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['ins_ts'], 'safe'],
            [['direction', 'phone_from', 'phone_to', 'status'], 'required'],
            [['direction', 'user_id', 'customer_id', 'status'], 'integer'],
            [['phone_from', 'phone_to'], 'string', 'max' => 255],
            [['customer_id'], 'exist', 'skipOnError' => true, 'targetClass' => Customer::class, 'targetAttribute' => ['customer_id' => 'id']],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['user_id' => 'id']],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'ins_ts' => Yii::t('app', 'Date'),
            'direction' => Yii::t('app', 'Direction'),
            'directionText' => Yii::t('app', 'Direction'),
            'user_id' => Yii::t('app', 'User ID'),
            'customer_id' => Yii::t('app', 'Customer ID'),
            'status' => Yii::t('app', 'Status'),
            'statusText' => Yii::t('app', 'Status'),
            'phone_from' => Yii::t('app', 'Caller Phone'),
            'phone_to' => Yii::t('app', 'Dialed Phone'),
            'user.fullname' => Yii::t('app', 'User'),
            'customer.name' => Yii::t('app', 'Client'),
        ];
    }

    /**
     * @return array
     */
    public static function getFullDirectionTexts(): array
    {
        return [
            self::DIRECTION_INCOMING => Yii::t('app', 'Incoming Call'),
            self::DIRECTION_OUTGOING => Yii::t('app', 'Outgoing Call'),
        ];
    }

    /**
     * @return string
     */
    public function getDurationText(): string
    {
        return self::durationText($this->duration);
    }

    /**
     * @param string $status
     * @param string $direction
     * @param int $duration
     * @return string
     */
    public static function totalStatusText(string $status, string $direction, int $duration = 720): string
    {
        if (
            $status == self::STATUS_NO_ANSWERED
            && $direction == self::DIRECTION_INCOMING
        ) {
            return Yii::t('app', 'Missed Call');
        }

        if (
            $status == self::STATUS_NO_ANSWERED
            && $direction == self::DIRECTION_OUTGOING
        ) {
            return Yii::t('app', 'Client No Answer');
        }

        $msg = self::fullDirectionText($direction, $duration);

        if ($duration) {
            $msg .= ' (' . self::durationText($duration) . ')';
        }

        return $msg;
    }

    /**
     * @param string $direction
     * @param int $duration
     * @return string
     */
    public static function fullDirectionText(string $direction, int $duration): string
    {
        return self::getFullDirectionTexts()[$direction] ?? $direction;
    }

    /**
     * @param int|null $duration
     * @return string
     */
    public static function durationText(int $duration = null): string
    {
        if (!is_null($duration)) {
            return $duration >= 3600 ? gmdate("H:i:s", $duration) : gmdate("i:s", $duration);
        }
        return '00:00';
    }

    /**
     * @param bool $hasComment
     * @param string|null $comment
     * @return string
     */
    public static function totalDisposition(bool $hasComment = true, string $comment = null): string
    {
        $t = [];
        if ($hasComment && $comment) {
            $t[] = $comment;
        }
        return implode(': ', $t);
    }
}
