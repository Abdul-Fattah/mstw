<?php

use yii\db\Migration;

/**
 * Class m231112_202551_add_status_data
 */
class m231112_202551_add_status_data extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->insert('status', [
            'name' => 'ايقاف',
        ]);

        $this->insert('status', [
            'name' => 'وفيات',
        ]);

        $this->insert('status', [
            'name' => 'ايقاف احترازي',
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m231112_202551_add_status_data cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m231112_202551_add_status_data cannot be reverted.\n";

        return false;
    }
    */
}
