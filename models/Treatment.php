<?php

namespace app\models;

use Yii;
use yii\behaviors\TimestampBehavior;

/**
 * This is the model class for table "{{%treatment}}".
 *
 * @property int $id
 * @property int $personal
 * @property int $disability
 * @property int $has_complications
 * @property string|null $complications_notes
 * @property int $had_surgery_last_six_months
 * @property string|null $surgery_notes
 * @property int $has_attending_doctor
 * @property string|null $doctor_name
 * @property string|null $doctor_address
 * @property string|null $doctor_phone
 * @property string|null $attending_doctor_notes
 * @property int $takes_medications
 * @property string|null $medications_notes
 * @property int $has_chronic_conditions
 * @property string|null $chronic_conditions_notes
 * @property int $had_firearm_accidents
 * @property string|null $firearm_accidents_notes
 * @property int $had_previous_illness
 * @property string|null $previous_illness_notes
 * @property int $received_treatment
 * @property string|null $treatment_notes
 * @property string|null $notes
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property string|null $created_at
 * @property string|null $updated_at
 *
 * @property User $createdBy
 * @property Disability $disability0
 * @property Personal $personal0
 * @property User $updatedBy
 */
class Treatment extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%treatment}}';
    }

    public function behaviors()
    {
        return [
            'timestamp' => [
                'class' => TimestampBehavior::class,
                'createdAtAttribute' => 'created_at',
                'updatedAtAttribute' => 'updated_at',
                'value' => new \yii\db\Expression('NOW()'),
                'attributes' => [
                    // Set 'created_at' only when creating a new record
                    self::EVENT_BEFORE_INSERT => ['created_at'],

                    // Set 'updated_at' only when updating an existing record
                    self::EVENT_BEFORE_UPDATE => ['updated_at'],
                ],
            ],
        ];
    }

public $disability_date;
//public $disability;

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
           // [['personal', 'disability', 'has_complications', 'had_surgery_last_six_months', 'has_attending_doctor', 'takes_medications', 'has_chronic_conditions', 'had_firearm_accidents', 'had_previous_illness', 'received_treatment'], 'required'],
            [['personal', 'disability', 'has_complications', 'had_surgery_last_six_months', 'has_attending_doctor', 'takes_medications', 'has_chronic_conditions', 'had_firearm_accidents', 'had_previous_illness', 'received_treatment', 'created_by', 'updated_by'], 'integer'],
            [['complications_notes', 'surgery_notes', 'attending_doctor_notes', 'medications_notes', 'chronic_conditions_notes', 'firearm_accidents_notes', 'previous_illness_notes', 'treatment_notes', 'notes'], 'string'],
            [['created_at', 'updated_at','disability_date'], 'safe'],
           // [['disability_date'], 'date', 'format' => 'yyyy-MM-dd'],
            [['doctor_name', 'doctor_address', 'doctor_phone'], 'string', 'max' => 255],
            [['created_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['created_by' => 'id']],
            [['updated_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['updated_by' => 'id']],
            [['personal'], 'exist', 'skipOnError' => true, 'targetClass' => Personal::class, 'targetAttribute' => ['personal' => 'id']],
            [['disability'], 'exist', 'skipOnError' => true, 'targetClass' => Disability::class, 'targetAttribute' => ['disability' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'personal' => Yii::t('app', 'Personal'),
            'disability' => Yii::t('app', 'Disability'),
            'has_complications' => Yii::t('app', 'Has Complications'),
            'complications_notes' => Yii::t('app', 'Complications Notes'),
            'had_surgery_last_six_months' => Yii::t('app', 'Had Surgery Last Six Months'),
            'surgery_notes' => Yii::t('app', 'Surgery Notes'),
            'has_attending_doctor' => Yii::t('app', 'Has Attending Doctor'),
            'doctor_name' => Yii::t('app', 'Doctor Name'),
            'doctor_address' => Yii::t('app', 'Doctor Address'),
            'doctor_phone' => Yii::t('app', 'Doctor Phone'),
            'attending_doctor_notes' => Yii::t('app', 'Attending Doctor Notes'),
            'takes_medications' => Yii::t('app', 'Takes Medications'),
            'medications_notes' => Yii::t('app', 'Medications Notes'),
            'has_chronic_conditions' => Yii::t('app', 'Has Chronic Conditions'),
            'chronic_conditions_notes' => Yii::t('app', 'Chronic Conditions Notes'),
            'had_firearm_accidents' => Yii::t('app', 'Had Firearm Accidents'),
            'firearm_accidents_notes' => Yii::t('app', 'Firearm Accidents Notes'),
            'had_previous_illness' => Yii::t('app', 'Had Previous Illness'),
            'previous_illness_notes' => Yii::t('app', 'Previous Illness Notes'),
            'received_treatment' => Yii::t('app', 'Received Treatment'),
            'treatment_notes' => Yii::t('app', 'Treatment Notes'),
            'notes' => Yii::t('app', 'Notes'),
            'created_by' => Yii::t('app', 'Created By'),
            'updated_by' => Yii::t('app', 'Updated By'),
            'created_at' => Yii::t('app', 'Created At'),
            'updated_at' => Yii::t('app', 'Updated At'),
        ];
    }

    /**
     * Gets query for [[CreatedBy]].
     *
     * @return \yii\db\ActiveQuery|yii\db\ActiveQuery
     */
    public function getCreatedBy()
    {
        return $this->hasOne(User::class, ['id' => 'created_by']);
    }

    /**
     * Gets query for [[Disability0]].
     *
     * @return \yii\db\ActiveQuery|DisabilityQuery
     */
    public function getDisability0()
    {
        return $this->hasOne(Disability::class, ['id' => 'disability']);
    }

    /**
     * Gets query for [[Personal0]].
     *
     * @return \yii\db\ActiveQuery|PersonalQuery
     */
    public function getPersonal0()
    {
        return $this->hasOne(Personal::class, ['id' => 'personal']);
    }

    /**
     * Gets query for [[UpdatedBy]].
     *
     * @return \yii\db\ActiveQuery|yii\db\ActiveQuery
     */
    public function getUpdatedBy()
    {
        return $this->hasOne(User::class, ['id' => 'updated_by']);
    }

    /**
     * {@inheritdoc}
     * @return TreatmentQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new TreatmentQuery(get_called_class());
    }
}
