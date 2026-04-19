<?php
namespace common\models;

use Yii;
use yii\db\ActiveRecord;


class Kontests extends ActiveRecord
{
    public static function tableName() {
        return '{{%kontests}}';
    }

    public function behaviors()
    {
        return [
            [
                'class' => \yii\behaviors\TimestampBehavior::class,
                'value' => date('Y-m-d H:i:s'), // Для поля типа dateTime
                'updatedAtAttribute' => false, // Если поля updated_at нет в таблице
            ],
        ];
    }

    public function rules()
    {
        return [
            [['kontest_name', 'kontest_start', 'kontest_finish'], 'required'],
            [['kontest_start', 'kontest_finish'], 'date', 'format' => 'php:Y-m-d'],
            [['kontest_name'], 'string', 'max' => 255],
        ];
    }

    public function create(): bool
    {
        if (!$this->save(false)) {
            return false;
        }

        return true;
    }

    public static function getActiveKontests()
    {
        return self::find()
            ->orderBy(['kontest_start' => SORT_DESC])
            ->all();
    }

    public function getWorks()
    {
        return $this->hasMany(KontestWork::class, ['kontest_id' => 'id']);
    }

//    public function getKontestById()
//    {
//        return $this->hasMany(Book::class, ['id' => 'book_id'])
//            ->viaTable('{{%book_author}}', ['author_id' => 'id']);
//    }



}