<?php

use yii\db\Migration;

/**
 * Class m231210_183400_state_to_personal
 */
class m231210_183400_state_to_personal extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
{
    $this->addColumn('personal', 'state', $this->integer(11)->defaultValue(1));
}

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m231210_183400_state_to_personal cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m231210_183400_state_to_personal cannot be reverted.\n";

        return false;
    }
    */
}
