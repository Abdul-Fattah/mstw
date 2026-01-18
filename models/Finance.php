<?php

namespace app\models;

use Yii;
use yii\behaviors\TimestampBehavior;

/**
 * This is the model class for table "{{%finance}}".
 *
 * @property int $id
 * @property int|null $personal
 * @property int|null $expenses
 * @property string|null $finance_date
 * @property float|null $finance_value
 * @property string|null $note
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property string|null $created_at
 * @property string|null $updated_at
 *
 * @property User $createdBy
 * @property Expenses $expenses0
 * @property Personal $personal0
 * @property User $updatedBy
 */
class Finance extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%finance}}';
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
            [['expenses'], 'required'],
            [['personal', 'expenses', 'created_by', 'updated_by'], 'integer'],
            [['finance_date', 'created_at', 'updated_at'], 'safe'],
            [['finance_value'], 'number'],
            [['note'], 'string'],
            [['created_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['created_by' => 'id']],
            [['updated_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['updated_by' => 'id']],
            [['personal'], 'exist', 'skipOnError' => true, 'targetClass' => Personal::class, 'targetAttribute' => ['personal' => 'id']],
            [['expenses'], 'exist', 'skipOnError' => true, 'targetClass' => Expenses::class, 'targetAttribute' => ['expenses' => 'id']],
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
            'expenses' => Yii::t('app', 'Expenses'),
            'finance_date' => Yii::t('app', 'Finance Date'),
            'finance_value' => Yii::t('app', 'Finance Value'),
            'note' => Yii::t('app', 'Note'),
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
     * Gets query for [[Expenses0]].
     *
     * @return \yii\db\ActiveQuery|ExpensesQuery
     */
    public function getExpenses0()
    {
        return $this->hasOne(Expenses::class, ['id' => 'expenses']);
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
     * @return FinanceQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new FinanceQuery(get_called_class());
    }
}
