<?php

use yii\db\Migration;

class m260115_161954_insert_one_cd extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->insert('{{%chronic_diseases}}', [
            'name' => 'السكري',
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m260115_161954_insert_one_cd cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m260115_161954_insert_one_cd cannot be reverted.\n";

        return false;
    }
    */
}
