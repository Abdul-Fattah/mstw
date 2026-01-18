<?php

namespace app\models;

/**
 * This is the ActiveQuery class for [[DisabilityPercent]].
 *
 * @see DisabilityPercent
 */
class DisabilityPercentQuery extends \yii\db\ActiveQuery
{
    /*public function active()
    {
        return $this->andWhere('[[status]]=1');
    }*/

    /**
     * {@inheritdoc}
     * @return DisabilityPercent[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * {@inheritdoc}
     * @return DisabilityPercent|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }
}
