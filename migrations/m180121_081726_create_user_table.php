<?php

use yii\db\Migration;

/**
 * Handles the creation of table `users`.
 */
class m180121_081726_create_user_table extends Migration
{
    /**
     * @inheritdoc
     */
    public function up()
    {
        $this->createTable('user', [
            'id' => $this->primaryKey(),
            'username' =>$this->string(),
            'password' =>$this->string(),
            'isActive'=>'enum("disabled","active") NOT NULL',
            'createedDate'=>$this->date(),
            'phone' =>$this->string(),
            'email' =>$this->string(),
            'path'=>$this->string()
        ]);
    }

    /**
     * @inheritdoc
     */
    public function down()
    {
        $this->dropTable('user');
    }
}
