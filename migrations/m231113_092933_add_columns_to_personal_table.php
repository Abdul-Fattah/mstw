<?php

use yii\db\Migration;

/**
 * Handles adding columns to table `{{%personal}}`.
 */
class m231113_092933_add_columns_to_personal_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        // Add columns
        $this->addColumn('personal', 'residence', $this->integer(11));
        $this->addColumn('personal', 'residence_reason', $this->integer(11));
        $this->addColumn('personal', 'chronic_diseases', $this->integer(11));
        $this->addColumn('personal', 'blood_type', $this->integer(11));
        $this->addColumn('personal', 'weight', $this->decimal(10, 2)); // adjust precision and scale as needed
        $this->addColumn('personal', 'height', $this->decimal(10, 2)); // adjust precision and scale as needed

        // Add foreign keys
        $this->addForeignKey('fk_personal_residence', 'personal', 'residence', 'residence', 'id', 'CASCADE', 'CASCADE');
        $this->addForeignKey('fk_personal_residence_reason', 'personal', 'residence_reason', 'residence_reason', 'id', 'CASCADE', 'CASCADE');
        $this->addForeignKey('fk_personal_chronic_diseases', 'personal', 'chronic_diseases', 'chronic_diseases', 'id', 'CASCADE', 'CASCADE');
        $this->addForeignKey('fk_personal_blood_type', 'personal', 'blood_type', 'blood_type', 'id', 'CASCADE', 'CASCADE');
   
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
    }
}
