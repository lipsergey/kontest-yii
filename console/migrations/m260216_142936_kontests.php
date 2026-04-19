<?php

use yii\db\Migration;

class m260216_142936_kontests extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%kontests}}', [
            'id' => $this->primaryKey(),
            'kontest_name' => $this->string(255)->notNull(),
            'kontest_start' => $this->date()->notNull(),
            'kontest_finish' => $this->date()->notNull(),
            'created_at' => $this->dateTime(),
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m260216_142936_kontests cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m260216_142936_kontests cannot be reverted.\n";

        return false;
    }
    */
}
