<?php
 
namespace app\models;
use Yii;
 
use yii\db\ActiveRecord;
 
class User extends ActiveRecord implements \yii\web\IdentityInterface
{

public $file;
public static function tableName() { return 'user'; }
 
   /**
 * @inheritdoc
 */
  public function rules()
  {
        return [
            [['username','password', 'isActive', 'email'], 'required'],
            ['id', 'primarykey'],
            [['username', 'email'], 'unique'],
            //[['email'],'unique'],
            [['permission'], 'safe'],
            [['username','password', 'phone', 'email'], 'string', 'max' => 250],
            ['email', 'email'],
            [['file'], 'file'],
            [['created_by', 'updated_by'], 'integer'],
        ];
  }
 

  public function attributeLabels()
  {
      return [
          'username' => Yii::t('app', 'Username'),
          'password'=> Yii::t('app', 'Password'),
          'phone'=> Yii::t('app', 'Phone'),
          'email'=> Yii::t('app', 'Email'),
          'isActive'=> Yii::t('app', 'Is Active'),
          'createedDate'=>Yii::t('app', 'Createed Date'),
          'file'=>Yii::t('app', 'img'),
          'permission' => Yii::t('app', 'Permission'),
          'created_by' => Yii::t('app','Created By'),
          'updated_by'=> Yii::t('app','Updated By'),
      ];
  }

public static function findIdentity($id) {
    $user = self::find()
            ->where([
                "id" => $id
            ])
            ->one();
    // if (!count($user)) {
    //     return null;
    // }
    return new static($user);
}
 
/**
 * @inheritdoc
 */
public static function findIdentityByAccessToken($token, $userType = null) {
 
    $user = self::find()
            ->where(["accessToken" => $token])
            ->one();
    if (!count($user)) {
        return null;
    }
    return new static($user);
}
 
/**
 * Finds user by username
 *
 * @param  string      $username
 * @return static|null
 */
public static function findByUsername($username) {
    $user = self::find()
            ->where([
                "username" => $username
            ])
            ->one();
    // if (!count($user)) {
    //     return null;
    // }
    return new static($user);
}
 
public static function findByUser($username) {
    print_r($username);
    die();
    $user = self::find()
            ->where([
                "username" => $username
            ])
            ->one();
    if (!count($user)) {
        return null;
    }
    return $user;
}
 
/**
 * @inheritdoc
 */
public function getId() {
    return $this->id;
}
 
/**
 * @inheritdoc
 */
public function getAuthKey() {
    //return $this->authKey;
}
 
/**
 * @inheritdoc
 */
public function validateAuthKey($authKey) {
    return $this->authKey === $authKey;
}
 
/**
 * Validates password
 *
 * @param  string  $password password to validate
 * @return boolean if password provided is valid for current user
 */
public function validatePassword($password) {
   // return md5($this->password) ===  ($password);
    return $this->password === md5($password);
}

}