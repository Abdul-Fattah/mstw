<?php

namespace app\models;

/**
 * This is the ActiveQuery class for [[Residence]].
 *
 * @see Residence
 */
class ResidenceQuery extends \yii\db\ActiveQuery
{
    /*public function active()
    {
        return $this->andWhere('[[status]]=1');
    }*/

    /**
     * {@inheritdoc}
     * @return Residence[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * {@inheritdoc}
     * @return Residence|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }
}
