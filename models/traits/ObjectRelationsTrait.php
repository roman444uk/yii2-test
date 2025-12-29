<?php

namespace app\models\traits;

use app\models\Customer;
use app\models\User;
use yii\db\ActiveQuery;

trait ObjectRelationsTrait
{
    /**
     * @return ActiveQuery
     */
    public function getCustomer(): ActiveQuery
    {
        return $this->hasOne(Customer::class, ['id' => 'customer_id']);
    }

    /**
     * @return ActiveQuery
     */
    public function getUser(): ActiveQuery
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }
}