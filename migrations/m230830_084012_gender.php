<?php

use yii\db\Migration;

/**
 * Class m230830_084012_gender
 */
class m230830_084012_gender extends Migration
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
        
        $this->createTable('gender', [
            'id' => $this->primaryKey(),
            'name' => $this->string(255),
            ], $tableOptions);

            $this->insert('gender',array(
                'name' => 'ذكر',
         ));
         $this->insert('gender',array(
            'name' => 'أنثي',
        ));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m230830_084012_gender cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m230830_084012_gender cannot be reverted.\n";

        return false;
    }
    */
}
