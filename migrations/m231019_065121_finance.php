<?php

use yii\db\Migration;

/**
 * Class m231019_065121_finance
 */
class m231019_065121_finance extends Migration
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
        
        $this->createTable('finance', [
            'id' => $this->primaryKey(),
            'personal' => $this->integer(11),
            'expenses' => $this->integer(11),
            'finance_date' => $this->date(),
            'finance_value' => $this->decimal(10, 3),
            'note' => $this->text(), 
            'created_by' => $this->integer(11),
            'updated_by' => $this->integer(11),
            'created_at' => $this->datetime(),
            'updated_at' => $this->datetime(),
            'FOREIGN KEY ([[created_by]]) REFERENCES user ([[id]]) ON DELETE CASCADE ON UPDATE CASCADE',
            'FOREIGN KEY ([[updated_by]]) REFERENCES user ([[id]]) ON DELETE CASCADE ON UPDATE CASCADE',
            'FOREIGN KEY ([[personal]]) REFERENCES personal ([[id]]) ON DELETE CASCADE ON UPDATE CASCADE',
            'FOREIGN KEY ([[expenses]]) REFERENCES expenses ([[id]]) ON DELETE CASCADE ON UPDATE CASCADE',
            
            ], $tableOptions);
    
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m231019_065121_finance cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m231019_065121_finance cannot be reverted.\n";

        return false;
    }
    */
}
