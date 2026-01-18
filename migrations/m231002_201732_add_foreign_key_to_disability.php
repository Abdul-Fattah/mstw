<?php

use yii\db\Migration;

/**
 * Class m231002_201732_add_foreign_key_to_disability
 */
class m231002_201732_add_foreign_key_to_disability extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addForeignKey(
            'fk_disability_swear',
            'disability',
            'swear',
            'swear', // Replace with the actual table name
            'id',
            'CASCADE',
            'CASCADE'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m231002_201732_add_foreign_key_to_disability cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m231002_201732_add_foreign_key_to_disability cannot be reverted.\n";

        return false;
    }
    */
}
