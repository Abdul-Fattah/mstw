<?php

use yii\db\Migration;

/**
 * Class m231114_075108_change_disability_percent_column
 */
class m231114_075108_change_disability_percent_column extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {   
        // $this->dropForeignKey('disability_ibfk_7', 'disability');
        // $this->dropIndex('disability_ibfk_7', 'disability');
    }
            
    

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m231114_075108_change_disability_percent_column cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m231114_075108_change_disability_percent_column cannot be reverted.\n";

        return false;
    }
    */
}
