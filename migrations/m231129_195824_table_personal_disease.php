<?php

use yii\db\Migration;

/**
 * Class m231129_195824_table_personal_disease
 */
class m231129_195824_table_personal_disease extends Migration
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
        
        $this->createTable('personal_disease', [
            'id' => $this->primaryKey(),
            'personal' => $this->integer(11),
            'diseases' =>  $this->integer(11),
            'created_by' => $this->integer(11),
            'updated_by' => $this->integer(11),
            'created_at' => $this->datetime(),
            'updated_at' => $this->datetime(),
            'FOREIGN KEY ([[created_by]]) REFERENCES user ([[id]]) ON DELETE CASCADE ON UPDATE CASCADE',
            'FOREIGN KEY ([[updated_by]]) REFERENCES user ([[id]]) ON DELETE CASCADE ON UPDATE CASCADE',
            'FOREIGN KEY ([[personal]]) REFERENCES personal ([[id]]) ON DELETE CASCADE ON UPDATE CASCADE',
            'FOREIGN KEY ([[diseases]]) REFERENCES diseases ([[id]]) ON DELETE CASCADE ON UPDATE CASCADE',
            
            ], $tableOptions);

    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m231129_195824_table_personal_disease cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m231129_195824_table_personal_disease cannot be reverted.\n";

        return false;
    }
    */
}
