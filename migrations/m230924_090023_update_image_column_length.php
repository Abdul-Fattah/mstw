<?php

use yii\db\Migration;

/**
 * Class m230924_090023_update_image_column_length
 */
class m230924_090023_update_image_column_length extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->alterColumn('personal', 'image', $this->string(1024));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m230924_090023_update_image_column_length cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m230924_090023_update_image_column_length cannot be reverted.\n";

        return false;
    }
    */
}
