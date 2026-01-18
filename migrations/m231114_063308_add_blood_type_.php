<?php

use yii\db\Migration;

/**
 * Class m231114_063308_add_blood_type_
 */
class m231114_063308_add_blood_type_ extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->insert('blood_type', [
            'name' => 'A+',
        ]);

        $this->insert('blood_type', [
            'name' => 'A-',
        ]);

        $this->insert('blood_type', [
            'name' => 'B+',
        ]);

        $this->insert('blood_type', [
            'name' => 'B-',
        ]);

        $this->insert('blood_type', [
            'name' => 'O+',
        ]);

        $this->insert('blood_type', [
            'name' => 'O-',
        ]);

        $this->insert('blood_type', [
            'name' => 'AB+',
        ]);

        $this->insert('blood_type', [
            'name' => 'AB-',
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m231114_063308_add_blood_type_ cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m231114_063308_add_blood_type_ cannot be reverted.\n";

        return false;
    }
    */
}
