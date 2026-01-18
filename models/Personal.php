<?php

namespace app\models;

use Yii;
use yii\behaviors\TimestampBehavior;


/**
 * This is the model class for table "{{%personal}}".
 *
 * @property int $id
 * @property int|null $personal_id
 * @property string $name
 * @property string|null $mother_name
 * @property string|null $date_of_birth
 * @property int|null $city
 * @property string|null $locality
 * @property string|null $nearest_point
 * @property string|null $phone
 * @property string|null $phone_kin
 * @property string|null $national_id
 * @property string|null $identity
 * @property string|null $passport
 * @property string|null $family_book_no
 * @property string|null $family_paper_no
 * @property string|null $family_reg_no
 * @property int|null $marital_status
 * @property int|null $gender
 * @property int|null $nationality
 * @property int|null $job
 * @property string|null $employer
 * @property string|null $work_address
 * @property string|null $image
 * @property string|null $barcode
 * @property int|null $status
 * @property string|null $drawer_no
 * @property int|null $office
 * @property int|null $bank
 * @property int|null $branch
 * @property string|null $account
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property string|null $created_at
 * @property string|null $updated_at
 * @property int|null $residence
 * @property int|null $residence_reason
 * @property int|null $chronic_diseases
 * @property int|null $blood_type
 * @property int|null $disability_percent
 * @property int|null $category_type 
 * 
 * 
 *
 * @property Bank $bank0
 * @property Branch $branch0
 * @property City $city0
 * @property User $createdBy
 * @property Disability[] $disabilities
 * @property Family[] $families
 * @property Gender $gender0
 * @property Image[] $images
 * @property Job $job0
 * @property MaritalStatus $maritalStatus
 * @property Nationality $nationality0
 * @property Office $office0
 * @property Status $status0
 * @property User $updatedBy
 */
class Personal extends \yii\db\ActiveRecord
{
    public $file;
   // public $name;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%personal}}';
    }

  //  public $File;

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
            [['personal_id', 'city', 'marital_status', 'disability_percent','category_type','gender', 'nationality', 'job', 'status', 'office', 'bank', 'branch', 'created_by', 'updated_by','residence','residence_reason','chronic_diseases','blood_type'], 'integer'],
            [['name'], 'string'],
            [['weight','height'], 'number'],
            //[['name'],'unique'],
            [['name','city','marital_status','nationality','category_type','job','status','office','bank','branch','residence','chronic_diseases'], 'required'],
            // ['national_id', 'match', 'pattern' => '/^[1256]\d{11}$/', 'message' => 'National ID must be 12 digits and start with 1, 2, 5, or 6.'],
            ['national_id', 'match', 'pattern' => '/^[1256][0-9]{11}$/', 'message' => 'الرقم الوطني يجب أن يتكون من 12 رقم ويجب أن يبدأ بـ 1، 2، 5، أو 6.'],
            //['name', 'match', 'pattern' => '/^[^ئىةأ]+$/u', 'message' => 'الحروف الممنوعة غير مسموح بها.'],
            //['name', 'match', 'pattern' => '/^[^أإآىئؤة]+$/u', 'message' => 'الحروف الممنوعة غير مسموح بها.'],
            //['national_id', 'match', 'pattern' => '/^[1256]\d{11}$/', 'message' => '<span style="color: red;">National ID must be 12 digits and start with 1, 2, 5, or 6.</span>'],
            [['file'], 'file', 'extensions' => 'jpeg, jpg, png, gif,pdf', 'maxSize'=>20*1024*1024, 'maxFiles'=>1000],
            [['date_of_birth', 'created_at', 'updated_at','file','gender'], 'safe'],
            [['name', 'mother_name', 'locality', 'nearest_point', 'phone', 'phone_kin', 'national_id', 'identity', 'passport', 'family_book_no', 'family_paper_no', 'family_reg_no', 'employer', 'work_address', 'image', 'barcode', 'drawer_no', 'account','r_fullname'], 'string', 'max' => 255],
            [['created_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['created_by' => 'id']],
            [['city'], 'exist', 'skipOnError' => true, 'targetClass' => City::class, 'targetAttribute' => ['city' => 'id']],
            [['status'], 'exist', 'skipOnError' => true, 'targetClass' => Status::class, 'targetAttribute' => ['status' => 'id']],
            [['updated_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['updated_by' => 'id']],
            [['marital_status'], 'exist', 'skipOnError' => true, 'targetClass' => MaritalStatus::class, 'targetAttribute' => ['marital_status' => 'id']],
            [['nationality'], 'exist', 'skipOnError' => true, 'targetClass' => Nationality::class, 'targetAttribute' => ['nationality' => 'id']],
            [['job'], 'exist', 'skipOnError' => true, 'targetClass' => Job::class, 'targetAttribute' => ['job' => 'id']],
            [['office'], 'exist', 'skipOnError' => true, 'targetClass' => Office::class, 'targetAttribute' => ['office' => 'id']],
            [['bank'], 'exist', 'skipOnError' => true, 'targetClass' => Bank::class, 'targetAttribute' => ['bank' => 'id']],
            [['branch'], 'exist', 'skipOnError' => true, 'targetClass' => Branch::class, 'targetAttribute' => ['branch' => 'id']],
            [['gender'], 'exist', 'skipOnError' => true, 'targetClass' => Gender::class, 'targetAttribute' => ['gender' => 'id']],
            [['category_type'], 'exist', 'skipOnError' => true, 'targetClass' => CategoryType::class, 'targetAttribute' => ['category_type' => 'id']],
            [['residence'], 'exist', 'skipOnError' => true, 'targetClass' => Residence::class, 'targetAttribute' => ['residence' => 'id']],
            [['residence_reason'], 'exist', 'skipOnError' => true, 'targetClass' => ResidenceReason::class, 'targetAttribute' => ['residence_reason' => 'id']],
            [['chronic_diseases'], 'exist', 'skipOnError' => true, 'targetClass' => ChronicDiseases::class, 'targetAttribute' => ['chronic_diseases' => 'id']],
            [['blood_type'], 'exist', 'skipOnError' => true, 'targetClass' => BloodType::class, 'targetAttribute' => ['blood_type' => 'id']],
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
    
            // Save the original name before replacements
            if ($insert) {
                $this->r_fullname = $this->name;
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
            'personal_id' => Yii::t('app', 'Personal ID'),
            'name' => Yii::t('app', 'Name'),
            'mother_name' => Yii::t('app', 'Mother Name'),
            'date_of_birth' => Yii::t('app', 'Date Of Birth'),
            'city' => Yii::t('app', 'City'),
            'locality' => Yii::t('app', 'Locality'),
            'nearest_point' => Yii::t('app', 'Nearest Point'),
            'phone' => Yii::t('app', 'Phone'),
            'phone_kin' => Yii::t('app', 'Phone Kin'),
            'national_id' => Yii::t('app', 'National ID'),
            'identity' => Yii::t('app', 'Identity'),
            'passport' => Yii::t('app', 'Passport'),
            'family_book_no' => Yii::t('app', 'Family Book No'),
            'family_paper_no' => Yii::t('app', 'Family Paper No'),
            'family_reg_no' => Yii::t('app', 'Family Reg No'),
            'marital_status' => Yii::t('app', 'Marital Status'),
            'gender' => Yii::t('app', 'Gender'),
            'nationality' => Yii::t('app', 'Nationality'),
            'job' => Yii::t('app', 'Job'),
            'disability_percent' => Yii::t('app', 'Disability Percent'),
            'employer' => Yii::t('app', 'Employer'),
            'work_address' => Yii::t('app', 'Work Address'),
            'image' => Yii::t('app', 'Image'),
            'barcode' => Yii::t('app', 'Barcode'),
            'status' => Yii::t('app', 'Status'),
            'drawer_no' => Yii::t('app', 'Drawer No'),
            'office' => Yii::t('app', 'Office'),
            'bank' => Yii::t('app', 'Bank'),
            'branch' => Yii::t('app', 'Branch'),
            'account' => Yii::t('app', 'Account'),
            'created_by' => Yii::t('app', 'Created By'),
            'updated_by' => Yii::t('app', 'Updated By'),
            'created_at' => Yii::t('app', 'Created At'),
            'updated_at' => Yii::t('app', 'Updated At'),
            'residence' => Yii::t('app', 'Residence'),
            'residence_reason' => Yii::t('app', 'Residence Reason'),
            'chronic_diseases' => Yii::t('app', 'Chronic Diseases'),
            'blood_type' => Yii::t('app', 'Blood Type'),
            'weight' => Yii::t('app', 'Weight'),
            'height' => Yii::t('app', 'Height'),
            'r_fullname' => Yii::t('app', 'r_fullname'),
            'category_type' => Yii::t('app', 'Category Type'),
            'status_date' => Yii::t('app', 'Status Date'),
            'status_notes' => Yii::t('app', 'Status Notes'),
            'rep_name' => Yii::t('app', 'Rep Name'),
            'rep_role' => Yii::t('app', 'Rep Role'),

            //'file' => Yii::t('app','File'),
            //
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
     * Gets query for [[Bank0]].
     *
     * @return \yii\db\ActiveQuery|BankQuery
     */
    public function getBank0()
    {
        return $this->hasOne(Bank::class, ['id' => 'bank']);
    }

    /**
     * Gets query for [[Branch0]].
     *
     * @return \yii\db\ActiveQuery|BranchQuery
     */
    public function getBranch0()
    {
        return $this->hasOne(Branch::class, ['id' => 'branch']);
    }

    /**
     * Gets query for [[City0]].
     *
     * @return \yii\db\ActiveQuery|CityQuery
     */
    public function getCity0()
    {
        return $this->hasOne(City::class, ['id' => 'city']);
    }

    /**
     * Gets query for [[CreatedBy]].
     *
   
     */
    public function getCreatedBy()
    {
        return $this->hasOne(User::class, ['id' => 'created_by']);
    }

    /**
     * Gets query for [[Disabilities]].
     *
     * @return \yii\db\ActiveQuery|DisabilityQuery
     */
    public function getDisabilities()
    {
        return $this->hasMany(Disability::class, ['personal' => 'id']);
    }

    /**
     * Gets query for [[Families]].
     *
     * @return \yii\db\ActiveQuery|FamilyQuery
     */
    public function getFamilies()
    {
        return $this->hasMany(Family::class, ['personal' => 'id']);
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
     * Gets query for [[Images]].
     *
     * @return \yii\db\ActiveQuery|ImageQuery
     */
    public function getImages()
    {
        return $this->hasMany(Image::class, ['personal' => 'id']);
    }

    /**
     * Gets query for [[Job0]].
     *
     * @return \yii\db\ActiveQuery|JobQuery
     */
    public function getJob0()
    {
        return $this->hasOne(Job::class, ['id' => 'job']);
    }

    /**
     * Gets query for [[MaritalStatus]].
     *
     * @return \yii\db\ActiveQuery|MaritalStatusQuery
     */
    public function getMaritalStatus()
    {
        return $this->hasOne(MaritalStatus::class, ['id' => 'marital_status']);
    }

    /**
     * Gets query for [[Nationality0]].
     *
     * @return \yii\db\ActiveQuery|NationalityQuery
     */
    public function getNationality0()
    {
        return $this->hasOne(Nationality::class, ['id' => 'nationality']);
    }

    /**
     * Gets query for [[Office0]].
     *
     * @return \yii\db\ActiveQuery|OfficeQuery
     */
    public function getOffice0()
    {
        return $this->hasOne(Office::class, ['id' => 'office']);
    }

    public function getresidence0()
    {
        return $this->hasOne(residence::class, ['id' => 'residence']);
    }

    public function getreason0()
    {
        return $this->hasOne(ResidenceReason::class, ['id' => 'residence_reason']);
    }

    public function getchronic0()
    {
        return $this->hasOne(ChronicDiseases::class, ['id' => 'chronic_diseases']);
    }

    public function getblood0()
    {
        return $this->hasOne(BloodType::class, ['id' => 'blood_type']);
    }

    /**
     * Gets query for [[Status0]].
     *
     * @return \yii\db\ActiveQuery|StatusQuery
     */
    public function getStatus0()
    {
        return $this->hasOne(Status::class, ['id' => 'status']);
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

    public function getTreatments() 
    { 
        return $this->hasMany(Treatment::class, ['personal' => 'id']); 
    } 

    /**
     * {@inheritdoc}
     * @return PersonalQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new PersonalQuery(get_called_class());
    }
}
