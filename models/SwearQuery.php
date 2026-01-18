<?php

namespace app\models;

/**
 * This is the ActiveQuery class for [[Swear]].
 *
 * @see Swear
 */
class SwearQuery extends \yii\db\ActiveQuery
{
    /*public function active()
    {
        return $this->andWhere('[[status]]=1');
    }*/

    /**
     * {@inheritdoc}
     * @return Swear[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * {@inheritdoc}
     * @return Swear|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }
}
