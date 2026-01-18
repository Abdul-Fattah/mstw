<?php

use yii\db\Migration;

/**
 * Class m230830_010111_status
 */
class m230830_010111_status extends Migration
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
        
        $this->createTable('status', [
            'id' => $this->primaryKey(),
            'name' => $this->string(255),
            ], $tableOptions);

            $this->insert('status',array(
                'name' => 'مستوفي',
         ));
         $this->insert('status',array(
            'name' => 'غير مستوفي',
        ));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m230830_010111_status cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m230830_010111_status cannot be reverted.\n";

        return false;
    }
    */
}
