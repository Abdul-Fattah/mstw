<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "{{%company_info}}".
 *
 * @property int $id
 * @property string $name
 * @property string $work
 * @property string $address
 * @property string $phone1
 * @property string $phone2
 * @property string $phone3
 * @property string $fax
 * @property string $email
 * @property string|null $path
 */
class CompanyInfo extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */

public $file;     public static function tableName()
    {
        return '{{%company_info}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['name', 'work', 'address', 'phone1', 'phone2', 'phone3', 'fax', 'email'], 'required'],
            [['address'], 'string'],
            [['name', 'work'], 'string', 'max' => 150],
            [['phone1', 'phone2', 'phone3', 'fax'], 'string', 'max' => 14],
            [['email'], 'string', 'max' => 100],
            [['path'], 'string', 'max' => 255],
            [['file'], 'file', 'extensions' => 'jpeg, jpg, png, gif,pdf', 'maxSize'=>20*1024*1024, 'maxFiles'=>1000],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'name' => Yii::t('app', 'Name'),
            'work' => Yii::t('app', 'Work'),
            'address' => Yii::t('app', 'Address'),
            'phone1' => Yii::t('app', 'Phone1'),
            'phone2' => Yii::t('app', 'Phone2'),
            'phone3' => Yii::t('app', 'Phone3'),
            'fax' => Yii::t('app', 'Fax'),
            'email' => Yii::t('app', 'Email'),
            'path' => Yii::t('app', 'Path'),
            'file' => Yii::t('app', 'Logo'),
        ];
    }

    /**
     * {@inheritdoc}
     * @return CompanyInfoQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new CompanyInfoQuery(get_called_class());
    }
}
