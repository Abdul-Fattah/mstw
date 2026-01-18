<?php

namespace app\models;

/**
 * This is the ActiveQuery class for [[PersonalDisease]].
 *
 * @see PersonalDisease
 */
class PersonalDiseaseQuery extends \yii\db\ActiveQuery
{
    /*public function active()
    {
        return $this->andWhere('[[status]]=1');
    }*/

    /**
     * {@inheritdoc}
     * @return PersonalDisease[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * {@inheritdoc}
     * @return PersonalDisease|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }
}
