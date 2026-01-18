<?php

use yii\db\Migration;

/**
 * Class m231119_102517_add_columans_to_user
 */
class m231119_102517_add_columans_to_user extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        // Add columns
        $this->addColumn('user', 'created_by', $this->integer(11));
        $this->addColumn('user', 'updated_by', $this->integer(11));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m231119_102517_add_columans_to_user cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m231119_102517_add_columans_to_user cannot be reverted.\n";

        return false;
    }
    */
}
