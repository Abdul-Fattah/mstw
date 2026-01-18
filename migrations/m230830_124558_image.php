<?php

use yii\db\Migration;

/**
 * Class m230830_124558_image
 */
class m230830_124558_image extends Migration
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
         
        $this->createTable('image', [ 
            'id' => $this->primaryKey(), 
            'personal' => $this->integer(255),
            'path' => $this->string(1024), 
            'name' => $this->string(255), 
            'created_by' => $this->integer(11),
            'updated_by' => $this->integer(11),
            'created_at' => $this->datetime(),
            'updated_at' => $this->datetime(),
            'FOREIGN KEY ([[created_by]]) REFERENCES user ([[id]]) ON DELETE CASCADE ON UPDATE CASCADE',
            'FOREIGN KEY ([[updated_by]]) REFERENCES user ([[id]]) ON DELETE CASCADE ON UPDATE CASCADE',
            'FOREIGN KEY ([[personal]]) REFERENCES personal ([[id]]) ON DELETE CASCADE ON UPDATE CASCADE',
            ], $tableOptions); 
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m230830_124558_image cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m230830_124558_image cannot be reverted.\n";

        return false;
    }
    */
}
