<?php

namespace app\models;

/**
 * This is the ActiveQuery class for [[ResidenceReason]].
 *
 * @see ResidenceReason
 */
class ResidenceReasonQuery extends \yii\db\ActiveQuery
{
    /*public function active()
    {
        return $this->andWhere('[[status]]=1');
    }*/

    /**
     * {@inheritdoc}
     * @return ResidenceReason[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * {@inheritdoc}
     * @return ResidenceReason|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }
}
