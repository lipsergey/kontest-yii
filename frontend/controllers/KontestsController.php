<?php

namespace frontend\controllers;

use Yii;
use common\models\Kontests;
use common\models\KontestsSearch;
use common\models\KontestsWork;
use yii\web\Controller;

class KontestsController extends Controller
{

    public function actionIndex()
    {
        $searchModel = new KontestsSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams, false);

        return $this->render('index', [
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionView($id)
    {
        $model = Kontests::find()->where(['id' => $id])->with('works')->one();

        if (!$model) {
            throw new \yii\web\NotFoundHttpException('Конкурс не найден.');
        }

        return $this->render('view', [
            'model' => $model,
            'works' => $model->works,
        ]);
    }


}