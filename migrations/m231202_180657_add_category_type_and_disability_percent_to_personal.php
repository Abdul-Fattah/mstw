<?php

use yii\db\Migration;

/**
 * Class m231202_180657_add_category_type_and_disability_percent_to_personal
 */
class m231202_180657_add_category_type_and_disability_percent_to_personal extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        // Add the columns
        $this->addColumn('personal', 'category_type', $this->integer(11));
        $this->addColumn('personal', 'disability_percent', $this->string(250));
        
        // Add the foreign key constraint
        $this->addForeignKey(
            'fk-personal-category_type',
            'personal',
            'category_type',
            'category_type',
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
        echo "m231202_180657_add_category_type_and_disability_percent_to_personal cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m231202_180657_add_category_type_and_disability_percent_to_personal cannot be reverted.\n";

        return false;
    }
    */
}
