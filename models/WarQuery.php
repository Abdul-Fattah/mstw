<?php

namespace app\models;

/**
 * This is the ActiveQuery class for [[War]].
 *
 * @see War
 */
class WarQuery extends \yii\db\ActiveQuery
{
    /*public function active()
    {
        return $this->andWhere('[[status]]=1');
    }*/

    /**
     * {@inheritdoc}
     * @return War[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * {@inheritdoc}
     * @return War|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }
}
