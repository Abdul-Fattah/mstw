<?php

namespace app\models;

/**
 * This is the ActiveQuery class for [[Disability]].
 *
 * @see Disability
 */
class DisabilityQuery extends \yii\db\ActiveQuery
{
    /*public function active()
    {
        return $this->andWhere('[[status]]=1');
    }*/

    /**
     * {@inheritdoc}
     * @return Disability[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * {@inheritdoc}
     * @return Disability|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }
}
