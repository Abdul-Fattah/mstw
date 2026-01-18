<?php

namespace app\models;

/**
 * This is the ActiveQuery class for [[PersonalStatus]].
 *
 * @see PersonalStatus
 */
class PersonalStatusQuery extends \yii\db\ActiveQuery
{
    /*public function active()
    {
        return $this->andWhere('[[status]]=1');
    }*/

    /**
     * {@inheritdoc}
     * @return PersonalStatus[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * {@inheritdoc}
     * @return PersonalStatus|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }
}
