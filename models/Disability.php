<?php

namespace app\models;

use Yii;
use yii\behaviors\TimestampBehavior;

/**
 * This is the model class for table "{{%disability}}".
 *
 * @property int $id
 * @property int $personal
 * @property int|null $disability_type
 * @property string|null $disability_descr
 * @property string|null $disability_data
 * @property int|null $swear
 * @property int|null $disability_percent
 * @property int|null $category_type 
 * @property int|null $war
 * @property string|null $reason_it
 * @property string|null $where_it
 * @property string|null $note
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property string|null $created_at
 * @property string|null $updated_at
 *
 * @property CategoryType $categoryType
 * @property User $createdBy
 * @property DisabilityPercent $disabilityPercent
 * @property DisabilityType $disabilityType
 * @property Personal $personal0
 * @property User $updatedBy
 * @property War $war0
 */
class Disability extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%disability}}';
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



    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['personal','disability_type','swear','war'], 'required'],
            [['personal', 'disability_type', 'swear',  'category_type', 'war', 'created_by', 'updated_by','disability_percent'], 'integer'],
            [['disability_data', 'created_at', 'updated_at'], 'safe'],
            [['disability_descr',], 'string', 'max' => 555],
        
            [['reason_it', 'where_it', 'note'], 'string', 'max' => 255],
            [['created_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['created_by' => 'id']],
            [['updated_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['updated_by' => 'id']],
            [['personal'], 'exist', 'skipOnError' => true, 'targetClass' => Personal::class, 'targetAttribute' => ['personal' => 'id']],
            [['disability_type'], 'exist', 'skipOnError' => true, 'targetClass' => DisabilityType::class, 'targetAttribute' => ['disability_type' => 'id']],
            [['war'], 'exist', 'skipOnError' => true, 'targetClass' => War::class, 'targetAttribute' => ['war' => 'id']],
            [['category_type'], 'exist', 'skipOnError' => true, 'targetClass' => CategoryType::class, 'targetAttribute' => ['category_type' => 'id']],
            //[['disability_percent'], 'exist', 'skipOnError' => true, 'targetClass' => DisabilityPercent::class, 'targetAttribute' => ['disability_percent' => 'id']],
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
            'disability_type' => Yii::t('app', 'Disability Type'),
            'disability_descr' => Yii::t('app', 'Disability Descr'),
            'disability_data' => Yii::t('app', 'Disability Data'),
            'swear' => Yii::t('app', 'Swear'),
            'disability_percent' => Yii::t('app', 'Disability Percent'),
            'category_type' => Yii::t('app', 'Category Type'),
            'war' => Yii::t('app', 'War'),
            'reason_it' => Yii::t('app', 'Reason It'),
            'where_it' => Yii::t('app', 'Where It'),
            'note' => Yii::t('app', 'Note'),
            'created_by' => Yii::t('app', 'Created By'),
            'updated_by' => Yii::t('app', 'Updated By'),
            'created_at' => Yii::t('app', 'Created At'),
            'updated_at' => Yii::t('app', 'Updated At'),
        ];
    }

    /**
     * Gets query for [[CategoryType]].
     *
     * @return \yii\db\ActiveQuery|CategoryTypeQuery
     */
    public function getCategoryType()
    {
        return $this->hasOne(CategoryType::class, ['id' => 'category_type']);
    }

    /**
     * Gets query for [[CreatedBy]].
     *
     * return \yii\db\ActiveQuery|UserQuery
     */
    public function getCreatedBy()
    {
        return $this->hasOne(User::class, ['id' => 'created_by']);
    }

    /**
     * Gets query for [[DisabilityPercent]].
     *
     * @return \yii\db\ActiveQuery|DisabilityPercentQuery
     */
    // public function getDisabilityPercent()
    // {
    //     return $this->hasOne(DisabilityPercent::class, ['id' => 'disability_percent']);
    // }

    /**
     * Gets query for [[DisabilityType]].
     *
     * @return \yii\db\ActiveQuery|DisabilityTypeQuery
     */
    public function getDisabilityType()
    {
        return $this->hasOne(DisabilityType::class, ['id' => 'disability_type']);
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

    public function getTreatment0()
{
    return $this->hasMany(Treatment::class, ['disability' => 'id']);
}

    /**
     * Gets query for [[UpdatedBy]].
     *
     * return \yii\db\ActiveQuery|UserQuery
     */
    public function getUpdatedBy()
    {
        return $this->hasOne(User::class, ['id' => 'updated_by']);
    }

    /**
     * Gets query for [[War0]].
     *
     * @return \yii\db\ActiveQuery|WarQuery
     */
    public function getWar0()
    {
        return $this->hasOne(War::class, ['id' => 'war']);
    }


    public function getSwear0()
    {
        return $this->hasOne(Swear::class, ['id' => 'swear']);
    }

		   /**
    * Gets query for [[Swear0]]. 
    * 
    * @return \yii\db\ActiveQuery|SwearQuery 
    */ 

  
    /** 
     * Gets query for [[Treatments]]. 
     * 
     * @return \yii\db\ActiveQuery|TreatmentQuery 
     */ 
    public function getTreatments() 
    { 
        return $this->hasMany(Treatment::class, ['disability' => 'id']); 
    } 

    /**
     * {@inheritdoc}
     * @return DisabilityQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new DisabilityQuery(get_called_class());
    }
}
