<?php

use yii\db\Migration;

/**
 * Class m231113_094930_add_rfullname_to_personal_table
 */
class m231113_094930_add_rfullname_to_personal_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('personal', 'r_fullname', $this->string());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m231113_094930_add_rfullname_to_personal_table cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m231113_094930_add_rfullname_to_personal_table cannot be reverted.\n";

        return false;
    }
    */
}
