<?php

use yii\db\Migration;

/**
 * Class m230830_090532_personal
 */
class m230830_090532_personal extends Migration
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
        
        $this->createTable('personal', [
            'id' => $this->primaryKey(),
            'personal_id' => $this->integer(50),
            'name' => $this->string(255)->notNull(),
            'mother_name' => $this->string(255),
            'date_of_birth' => $this->date(),
            'city' => $this->integer(11),
            'locality' => $this->string(255),
            'nearest_point' => $this->string(255),
            'phone' => $this->string(255),
            'phone_kin' => $this->string(255),
            'national_id' => $this->string(255),
            'identity' => $this->string(255),
            'passport' => $this->string(255),
            'family_book_no' => $this->string(255),
            'family_paper_no' => $this->string(255),
            'family_reg_no' => $this->string(255),
            'marital_status' => $this->integer(11),
            'gender' => $this->integer(11),
            'nationality' => $this->integer(11),
            'job' => $this->integer(11),
            'employer' => $this->string(255),
            'work_address' => $this->string(255),
            'image' => $this->string(255),
            'barcode' => $this->string(255),
            'status' => $this->integer(11), 
            'drawer_no'=> $this->string(255), 
            'office' => $this->integer(11),
            'bank' => $this->integer(11),
            'branch' => $this->integer(11),
            'account' => $this->string(255),
            'created_by' => $this->integer(11),
            'updated_by' => $this->integer(11),
            'created_at' => $this->datetime(),
            'updated_at' => $this->datetime(),
            'FOREIGN KEY ([[created_by]]) REFERENCES user ([[id]]) ON DELETE CASCADE ON UPDATE CASCADE',
            'FOREIGN KEY ([[updated_by]]) REFERENCES user ([[id]]) ON DELETE CASCADE ON UPDATE CASCADE',
            'FOREIGN KEY ([[marital_status]]) REFERENCES marital_status ([[id]]) ON DELETE CASCADE ON UPDATE CASCADE',
            'FOREIGN KEY ([[nationality]]) REFERENCES nationality ([[id]]) ON DELETE CASCADE ON UPDATE CASCADE',
            'FOREIGN KEY ([[job]]) REFERENCES job ([[id]]) ON DELETE CASCADE ON UPDATE CASCADE',
            'FOREIGN KEY ([[office]]) REFERENCES office ([[id]]) ON DELETE CASCADE ON UPDATE CASCADE',
            'FOREIGN KEY ([[bank]]) REFERENCES bank ([[id]]) ON DELETE CASCADE ON UPDATE CASCADE',
            'FOREIGN KEY ([[branch]]) REFERENCES branch ([[id]]) ON DELETE CASCADE ON UPDATE CASCADE',
            'FOREIGN KEY ([[gender]]) REFERENCES gender ([[id]]) ON DELETE CASCADE ON UPDATE CASCADE',
            'FOREIGN KEY ([[city]]) REFERENCES city ([[id]]) ON DELETE CASCADE ON UPDATE CASCADE',
            'FOREIGN KEY ([[status]]) REFERENCES status ([[id]]) ON DELETE CASCADE ON UPDATE CASCADE',
            
        ], $tableOptions);
        
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m230830_090532_personal cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m230830_090532_personal cannot be reverted.\n";

        return false;
    }
    */
}
