<?php

use yii\db\Migration;

class m260216_142944_kontest_work extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%kontest_work}}', [
            'id' => $this->primaryKey(),
            'kontest_id' => $this->integer()->notNull(),
            'work_name' => $this->string(255)->notNull(),
            'author_id' => $this->integer()->notNull(),
            'work_cover' => $this->string(255),
            'work_image' => $this->string(255),
            'created_at' => $this->dateTime(),
        ]);

        $this->addForeignKey(
            'fk-kontest_id-kontest_work_id',
            '{{%kontest_work}}',
            'kontest_id',
            '{{%kontests}}',
            'id',
            'CASCADE'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m260216_142944_kontest_work cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m260216_142944_kontest_work cannot be reverted.\n";

        return false;
    }
    */
}
