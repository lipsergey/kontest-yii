<?php

namespace common\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\Kontests;


class KontestsSearch extends Kontests
{
    public function search($params, $isAdmin = false)
    {
        $query = Kontests::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => ['defaultOrder' => ['kontest_start' => SORT_DESC]],
        ]);

        $this->load($params);

        if (!$this->validate()) {
            return $dataProvider;
        }

        if (!$isAdmin) {
            $query->andWhere(['>=', 'kontest_finish', date('Y-m-d')]);
        }

        $query->andFilterWhere(['like', 'kontest_name', $this->kontest_name]);

        return $dataProvider;
    }


}
