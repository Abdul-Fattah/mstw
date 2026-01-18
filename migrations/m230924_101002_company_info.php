<?php

use yii\db\Migration;

/**
 * Class m230924_101002_company_info
 */
class m230924_101002_company_info extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {

        $tableOptions = null; 
        if ($this->db->driverName === 'mysql') { 
            $tableOptions = 'CHARACTER SET utf8 COLLATE utf8_general_ci ENGINE=InnoDB'; 
        } 
            
        $this->createTable('company_info',[
            'id' =>$this->primaryKey(),
            'name' =>$this->string(150)->notNull(),
            'work' =>$this->string(150)->notNull(),
            'address' =>$this->text()->notNull(),
            'phone1' =>$this->string(14)->notNull(),
            'phone2' =>$this->string(14)->notNull(),
            'phone3' =>$this->string(14)->notNull(),
            'fax' =>$this->string(14)->notNull(),
            'email' =>$this->string(100)->notNull(),
            'path'=>$this->string()
            ], $tableOptions);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m230924_101002_company_info cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m230924_101002_company_info cannot be reverted.\n";

        return false;
    }
    */
}
