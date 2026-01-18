<?php

use yii\db\Migration;

/**
 * Class m231202_182712_disability_percent_to_int
 */
class m231202_182712_disability_percent_to_int extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->alterColumn('personal', 'disability_percent', $this->integer(11));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m231202_182712_disability_percent_to_int cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m231202_182712_disability_percent_to_int cannot be reverted.\n";

        return false;
    }
    */
}
