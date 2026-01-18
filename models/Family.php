<?php

namespace app\models;

use Yii;
use yii\behaviors\TimestampBehavior;
/**
 * This is the model class for table "{{%family}}".
 *
 * @property int $id
 * @property int $personal
 * @property string $name
 * @property int|null $family_type
 * @property int|null $gender
 * @property string|null $national_id
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property string|null $created_at
 * @property string|null $updated_at
 *
 * @property User $createdBy
 * @property FamilyType $familyType
 * @property Gender $gender0
 * @property Personal $personal0
 * @property User $updatedBy
 */
class Family extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%family}}';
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
            [['personal', 'name','family_type'], 'required'],
            ['national_id', 'match', 'pattern' => '/^[1256][0-9]{11}$/', 'message' => 'الرقم الوطني يجب أن يتكون من 12 رقم ويجب أن يبدأ بـ 1، 2، 5، أو 6.'],
            [['personal', 'family_type', 'gender', 'created_by', 'updated_by'], 'integer'],
            [['created_at', 'updated_at'], 'safe'],
            [['name', 'national_id'], 'string', 'max' => 255],
            [['created_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['created_by' => 'id']],
            [['updated_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['updated_by' => 'id']],
            [['personal'], 'exist', 'skipOnError' => true, 'targetClass' => Personal::class, 'targetAttribute' => ['personal' => 'id']],
            [['family_type'], 'exist', 'skipOnError' => true, 'targetClass' => FamilyType::class, 'targetAttribute' => ['family_type' => 'id']],
            [['gender'], 'exist', 'skipOnError' => true, 'targetClass' => Gender::class, 'targetAttribute' => ['gender' => 'id']],
        ];
    }

    public function beforeSave($insert)
    {
        if (parent::beforeSave($insert)) {
            // التحقق من الرقم الوطني وتعيين الجنس
            $national_id = $this->national_id; // استبدل national_id بالحقل الخاص بالرقم الوطني
    
            if (in_array(substr($national_id, 0, 1), ['1', '5'])) {
                $this->gender = 1;
            } elseif (in_array(substr($national_id, 0, 1), ['2', '6'])) {
                $this->gender = 2;
            }    
    
            // Define the letter replacements
            $letterReplacements = [
                'أ' => 'ا',
                'إ' => 'ا',
                'آ' => 'ا',
                'ى' => 'ي',
                'ئ' => 'ي',
                'ؤ' => 'و',
                'ة' => 'ه',
                'لآ' => 'لا',
                'لأ' => 'لا',
                'لإ' => 'لا',
            ];
    
            // Apply letter replacements to specific attributes
            $attributesToReplace = ['name']; // Add other attributes as needed
    
            foreach ($attributesToReplace as $attribute) {
                if (isset($this->$attribute)) {
                    $this->$attribute = strtr($this->$attribute, $letterReplacements);
                }
            }
    
            return true;
        }
    
        return false;
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'personal' => Yii::t('app', 'Personal'),
            'name' => Yii::t('app', 'Name'),
            'family_type' => Yii::t('app', 'Family Type'),
            'gender' => Yii::t('app', 'Gender'),
            'national_id' => Yii::t('app', 'National ID'),
            'created_by' => Yii::t('app', 'Created By'),
            'updated_by' => Yii::t('app', 'Updated By'),
            'created_at' => Yii::t('app', 'Created At'),
            'updated_at' => Yii::t('app', 'Updated At'),
        ];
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
     * Gets query for [[FamilyType]].
     *
     * @return \yii\db\ActiveQuery|FamilyTypeQuery
     */
    public function getFamilyType()
    {
        return $this->hasOne(FamilyType::class, ['id' => 'family_type']);
    }

    /**
     * Gets query for [[Gender0]].
     *
     * @return \yii\db\ActiveQuery|GenderQuery
     */
    public function getGender0()
    {
        return $this->hasOne(Gender::class, ['id' => 'gender']);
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
     * return \yii\db\ActiveQuery|UserQuery
     */
    public function getUpdatedBy()
    {
        return $this->hasOne(User::class, ['id' => 'updated_by']);
    }

    /**
     * {@inheritdoc}
     * @return FamilyQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new FamilyQuery(get_called_class());
    }
}
