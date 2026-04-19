<?php
namespace frontend\controllers;

use Yii;
use common\models\KontestWork;
use yii\web\Controller;
use yii\web\UploadedFile;
use yii\filters\AccessControl;

class WorkController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => \yii\filters\AccessControl::class,
                'only' => ['create', 'update', 'delete'],
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
        ];
    }

    public function actionCreate($kontest_id)
    {
        $model = new KontestWork([
            'kontest_id' => $kontest_id,
            'author_id' => Yii::$app->user->id,
        ]);

        if ($model->load(Yii::$app->request->post())) {
            $model->imageFile = UploadedFile::getInstance($model, 'imageFile');

            if ($model->uploadAndSave()) {
                Yii::$app->session->setFlash('success', 'Работа принята на конкурс!');
                return $this->redirect(['kontest/view', 'id' => $kontest_id]);
            }
        }

        return $this->render('create', ['model' => $model]);
    }

    public function actionView($id)
    {
        $model = \common\models\KontestWork::findOne($id);

        if ($model === null) {
            throw new \yii\web\NotFoundHttpException('Работа не найдена.');
        }

        return $this->render('view', [
            'model' => $model,
        ]);
    }
}
