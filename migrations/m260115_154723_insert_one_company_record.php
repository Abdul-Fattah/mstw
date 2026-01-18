<?php

use yii\db\Migration;

class m260115_154723_insert_one_company_record extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->insert('{{%company_info}}', [
            'name' => 'شركة النموذج',
            'work' => 'تطوير البرمجيات',
            'address' => 'طرابلس، ليبيا',
            'phone1' => '0922123456',
            'phone2' => '0922987654',
            'phone3' => '0922001122',
            'fax' => '0922123344',
            'email' => 'example@company.com',
            'path' => 'uploads/logo.png',
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m260115_154723_insert_one_company_record cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m260115_154723_insert_one_company_record cannot be reverted.\n";

        return false;
    }
    */
}
