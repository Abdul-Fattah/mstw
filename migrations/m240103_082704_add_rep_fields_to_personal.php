<?php

use yii\db\Migration;

/**
 * Class m240103_082704_add_rep_fields_to_personal
 */
class m240103_082704_add_rep_fields_to_personal extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('personal', 'status_date', $this->date());
        $this->addColumn('personal', 'status_notes', $this->text());
        $this->addColumn('personal', 'rep_name', $this->string(255));
        $this->addColumn('personal', 'rep_role', $this->string(255));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m240103_082704_add_rep_fields_to_personal cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m240103_082704_add_rep_fields_to_personal cannot be reverted.\n";

        return false;
    }
    */
}
