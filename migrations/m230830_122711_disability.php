<?php

use yii\db\Migration;

/**
 * Class m230830_122711_disability
 */
class m230830_122711_disability extends Migration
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
        
        $this->createTable('disability', [
            'id' => $this->primaryKey(),
            //اضافة جدول حرب مربوط هنا
            'personal' => $this->integer(11)->notNull(),
            'disability_type' => $this->integer(11),
            'disability_descr' => $this->string(555),
            'disability_data' => $this->date(),
            'swear'=>$this->integer(11),
            'disability_percent' => $this->integer(11),
            'category_type' =>$this->integer(11),
            'war' => $this->integer(11),
            'reason_it' => $this->string(255),
            'where_it' => $this->string(255),
            'note'=> $this->string(255),
            //'national_id' => $this->string(255),
            'created_by' => $this->integer(11),
            'updated_by' => $this->integer(11),
            'created_at' => $this->datetime(),
            'updated_at' => $this->datetime(),
            'FOREIGN KEY ([[created_by]]) REFERENCES user ([[id]]) ON DELETE CASCADE ON UPDATE CASCADE',
            'FOREIGN KEY ([[updated_by]]) REFERENCES user ([[id]]) ON DELETE CASCADE ON UPDATE CASCADE',
            'FOREIGN KEY ([[personal]]) REFERENCES personal ([[id]]) ON DELETE CASCADE ON UPDATE CASCADE',
            'FOREIGN KEY ([[disability_type]]) REFERENCES disability_type ([[id]]) ON DELETE CASCADE ON UPDATE CASCADE',
            'FOREIGN KEY ([[war]]) REFERENCES war ([[id]]) ON DELETE CASCADE ON UPDATE CASCADE',
            'FOREIGN KEY ([[category_type]]) REFERENCES category_type ([[id]]) ON DELETE CASCADE ON UPDATE CASCADE',
            'FOREIGN KEY ([[disability_percent]]) REFERENCES disability_percent ([[id]]) ON DELETE CASCADE ON UPDATE CASCADE',
            //FOREIGN KEY for other REFERENCES here
        ], $tableOptions);
        
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m230830_122711_disability cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m230830_122711_disability cannot be reverted.\n";

        return false;
    }
    */
}
