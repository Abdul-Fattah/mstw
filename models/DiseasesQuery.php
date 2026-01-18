<?php

namespace app\models;

/**
 * This is the ActiveQuery class for [[Diseases]].
 *
 * @see Diseases
 */
class diseasesQuery extends \yii\db\ActiveQuery
{
    /*public function active()
    {
        return $this->andWhere('[[status]]=1');
    }*/

    /**
     * {@inheritdoc}
     * @return Diseases[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * {@inheritdoc}
     * @return Diseases|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }
}
