<?php

namespace app\models\search;

use app\models\History;
use app\models\providers\HistoryDataProvider;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use yii\db\Expression;
use yii\db\Query;

/**
 * HistorySearch represents the model behind the search form about `app\models\History`.
 *
 * @property array $objects
 */
class HistorySearch extends History
{
    /**
     * @inheritdoc
     */
    public function rules(): array
    {
        return [
            [['customer_id', 'user_id'], 'integer'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function scenarios()
    {
        // bypass scenarios() implementation in the parent class
        return Model::scenarios();
    }

    /**
     * Creates data provider instance with search query applied
     *
     * @param array $params
     *
     * @return ActiveDataProvider
     */
    public function search($params)
    {
        $query = History::find();

        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $dataProvider->setSort([
            'defaultOrder' => [
                'ins_ts' => SORT_DESC,
                'id' => SORT_DESC
            ],
        ]);

        $this->load($params);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            $query->where('0=1');
            return $dataProvider;
        }

        $query->addSelect(array_merge($this->getDefaultSelect(), [
            'history.object_payload'
        ]));
        $query->with([
            'customer',
            'user',
        ]);

        if ($this->customer_id) {
            $query->andWhere(['customer_id' => $this->customer_id]);
        }

        if ($this->user_id) {
            $query->andWhere(['user_id' => $this->user_id]);
        }

        return $dataProvider;
    }

    /**
     * Creates raw query instance with search conditions applied
     *
     * @param array $params
     *
     * @return Query
     */
    public function searchRaw(array $params): Query
    {
        $query = (new Query())
            ->select(array_merge($this->getDefaultSelect(),[
                'user.username AS username',
                new Expression('JSON_UNQUOTE(JSON_EXTRACT(object_payload, \'$.message\')) AS payload_message'),
                new Expression('JSON_UNQUOTE(JSON_EXTRACT(object_payload, \'$.title\')) AS payload_title'),
            ]))
            ->from('history')
            ->leftJoin('customer', 'customer.id = history.customer_id')
            ->leftJoin('user', 'user.id = history.user_id')
            ->orderBy([
                'history.ins_ts' => SORT_DESC,
                'history.id' => SORT_DESC
            ]);

        $this->load($params);

        if (!$this->validate()) {
            return $query->where('0=1');
        }

        if ($this->customer_id) {
            $query->andWhere(['customer_id' => $this->customer_id]);
        }

        if ($this->user_id) {
            $query->andWhere(['user_id' => $this->user_id]);
        }

        return $query;
    }

    /**
     * @return string[]
     */
    protected function getDefaultSelect(): array
    {
        return [
            'history.id',
            'history.ins_ts',
            'history.customer_id',
            'history.user_id',
            'history.event',
            'history.object',
            'history.object_id',
            'history.message',
            'history.detail',
        ];
    }
}
