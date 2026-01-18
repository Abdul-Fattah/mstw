<?php

namespace app\models;

/**
 * This is the ActiveQuery class for [[CompanyInfo]].
 *
 * @see CompanyInfo
 */
class CompanyInfoQuery extends \yii\db\ActiveQuery
{
    /*public function active()
    {
        return $this->andWhere('[[status]]=1');
    }*/

    /**
     * {@inheritdoc}
     * @return CompanyInfo[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * {@inheritdoc}
     * @return CompanyInfo|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }
}
