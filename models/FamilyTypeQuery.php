<?php

namespace app\models;

/**
 * This is the ActiveQuery class for [[FamilyType]].
 *
 * @see FamilyType
 */
class FamilyTypeQuery extends \yii\db\ActiveQuery
{
    /*public function active()
    {
        return $this->andWhere('[[status]]=1');
    }*/

    /**
     * {@inheritdoc}
     * @return FamilyType[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * {@inheritdoc}
     * @return FamilyType|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }
}
