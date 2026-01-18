<?php

use yii\db\Migration;

/**
 * Class m231004_201713_treatment
 */
class m231004_201713_treatment extends Migration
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

    $this->createTable('treatment', [
        'id' => $this->primaryKey(),
        'personal' => $this->integer(11),
        'disability' => $this->integer(11),
        //'disability_date' => $this->date(), //  تاريخ الإصابة
        // 'disability_locations' => $this->string(), //  مواقع الإصابة في الجسم
        // 'disability_locations_notes' => $this->text(), // ملاحظات حول مواقع الإصابة
        'has_complications' => $this->integer(2),
        'complications_notes' => $this->text(), //  وجود مضاعفات
        'had_surgery_last_six_months' => $this->integer(2),
        'surgery_notes' => $this->text(), //  إجراء عمليات جراحية في الستة أشهر الأخيرة
        'has_attending_doctor' => $this->integer(2),
        'doctor_name' => $this->string(), // اسم الطبيب المتابع
        'doctor_address' => $this->string(), // عنوان الطبيب المتابع
        'doctor_phone' => $this->string(), // رقم هاتف الطبيب المتابع
        'attending_doctor_notes' => $this->text(), //  وجود طبيب مراجع  
        'takes_medications' => $this->integer(2),
        'medications_notes' => $this->text(), //  تناول الأدوية
        'has_chronic_conditions' => $this->integer(2),
        'chronic_conditions_notes' => $this->text(), //  وجود أمراض مزمنة
        'had_firearm_accidents' => $this->integer(2),
        'firearm_accidents_notes' => $this->text(), //  وجود عيارات نارية أو حوادث سير سابقة
        'had_previous_illness' => $this->integer(2),
        'previous_illness_notes' => $this->text(), //  وجود مرض سابق ونتج عنه مضاعفات
        'received_treatment' => $this->integer(2),
        'treatment_notes' => $this->text(), //  تلقي العلاج
        'notes' => $this->text(), // ملاحظات عامة
        'created_by' => $this->integer(11),
        'updated_by' => $this->integer(11),
        'created_at' => $this->datetime(),
        'updated_at' => $this->datetime(),
        'FOREIGN KEY ([[created_by]]) REFERENCES user ([[id]]) ON DELETE CASCADE ON UPDATE CASCADE',
        'FOREIGN KEY ([[updated_by]]) REFERENCES user ([[id]]) ON DELETE CASCADE ON UPDATE CASCADE',
        'FOREIGN KEY ([[personal]]) REFERENCES personal ([[id]]) ON DELETE CASCADE ON UPDATE CASCADE',
        'FOREIGN KEY ([[disability]]) REFERENCES disability ([[id]]) ON DELETE CASCADE ON UPDATE CASCADE',

    ], $tableOptions);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m231004_201713_treatment cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m231004_201713_treatment cannot be reverted.\n";

        return false;
    }
    */
}
