<?php
namespace common\models;

use Yii;
use yii\db\Expression;
use yii\behaviors\TimestampBehavior;
use yii\web\UploadedFile;
use yii\helpers\FileHelper;
use yii\db\ActiveRecord;
use yii\imagine\Image;

class KontestWork extends \yii\db\ActiveRecord
{
    public $imageFile;

    public static function tableName()
    {
        return '{{%kontest_work}}';
    }

    public function behaviors()
    {
        return [
            [
                'class' => TimestampBehavior::class,
                'value' => new Expression('NOW()'),
                'updatedAtAttribute' => false,
            ],
        ];
    }

    public function rules()
    {
        return [
            [['kontest_id', 'work_name'], 'required'],
            [['kontest_id', 'author_id'], 'integer'],
            [['work_name', 'work_cover', 'work_image'], 'string', 'max' => 255],
            [['imageFile'], 'file', 'skipOnEmpty' => false, 'extensions' => 'png, jpg, jpeg'],
        ];
    }

    public function uploadAndSave()
    {
        if ($this->validate()) {
            $path = 'uploads/works/' . Yii::$app->security->generateRandomString(12) . '.' . $this->imageFile->extension;
            $fullPath = Yii::getAlias('@frontend/web/') . $path;

            FileHelper::createDirectory(dirname($fullPath));

            if ($this->imageFile->saveAs($fullPath)) {
                $this->work_image = $path;

                $coverPath = 'uploads/works/thumb_' . basename($path);
                Image::thumbnail($fullPath, 400, 300)
                    ->save(Yii::getAlias('@frontend/web/') . $coverPath, ['quality' => 80]);

                $this->work_cover = $coverPath;

                return $this->save(false);
            }



            $dir = Yii::getAlias('@frontend/web/uploads/works/');
            FileHelper::createDirectory($dir);

            $fileName = Yii::$app->security->generateRandomString(12) . '.' . $this->imageFile->extension;
            $filePath = $dir . $fileName;

            if ($this->imageFile->saveAs($filePath)) {
                $this->work_image = 'uploads/works/' . $fileName;
                $this->work_cover = 'uploads/works/' . $fileName;

                return $this->save(false); // Валидация уже пройдена выше
            }
        }
        return false;
    }

    public function getAuthor()
    {
        return $this->hasOne(User::class, ['id' => 'author_id']);
    }
}