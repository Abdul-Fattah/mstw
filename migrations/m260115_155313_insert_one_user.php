<?php

use yii\db\Migration;

class m260115_155313_insert_one_user extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->insert('{{%user}}', [
            'username' => 'testuser',
            // كلمة المرور هنا مشفرة بـ bcrypt
            'password' => Yii::$app->getSecurity()->generatePasswordHash('12345678'),
            'isActive' => 'active',
            'createedDate' => date('Y-m-d'),
            'phone' => '0922123456',
            'email' => 'testuser@example.com',
            'path' => 'uploads/avatar.png',
            'created_by' => null,
            'updated_by' => null,
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m260115_155313_insert_one_user cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m260115_155313_insert_one_user cannot be reverted.\n";

        return false;
    }
    */
}
