<?php

namespace app\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\Personal;

/**
 * PersonalSearch represents the model behind the search form of `app\models\Personal`.
 */
class PersonalSearch extends Personal
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'personal_id', 'city', 'marital_status', 'gender', 'nationality', 'job', 'status', 'office', 'bank', 'branch', 'created_by', 'updated_by','residence','residence_reason','chronic_diseases','blood_type',], 'integer'],
            [['weight','height','r_fullname','name', 'mother_name', 'date_of_birth', 'locality', 'nearest_point', 'phone', 'phone_kin', 'national_id', 'identity', 'passport', 'family_book_no', 'family_paper_no', 'family_reg_no', 'employer', 'work_address', 'image', 'barcode', 'drawer_no', 'account', 'created_at', 'updated_at'], 'safe'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function scenarios()
    {
        // bypass scenarios() implementation in the parent class
        return Model::scenarios();
    }

    /**
     * Creates data provider instance with search query applied
     *
     * @param array $params
     *
     * @return ActiveDataProvider
     */

     
    // public function search($params)
    // {
    //     $query = Personal::find();

    //     // add conditions that should always apply here

    //     $dataProvider = new ActiveDataProvider([
    //         'query' => $query,
    //     ]);

    //     $this->load($params);

    //     if (!$this->validate()) {
    //         // uncomment the following line if you do not want to return any records when validation fails
    //         // $query->where('0=1');
    //         return $dataProvider;
    //     }

    //     // grid filtering conditions
    //     $query->andFilterWhere([
    //         'id' => $this->id,
    //         'personal_id' => $this->personal_id,
    //         'date_of_birth' => $this->date_of_birth,
    //         'city' => $this->city,
    //         'marital_status' => $this->marital_status,
    //         'gender' => $this->gender,
    //         'nationality' => $this->nationality,
    //         'job' => $this->job,
    //         'status' => $this->status,
    //         'office' => $this->office,
    //         'bank' => $this->bank,
    //         'branch' => $this->branch,
    //         'created_by' => $this->created_by,
    //         'updated_by' => $this->updated_by,
    //         'created_at' => $this->created_at,
    //         'updated_at' => $this->updated_at,
    //         'residence' => $this->residence,
    //         'residence_reason' => $this->residence_reason,
    //         'chronic_diseases' => $this->chronic_diseases,
    //         'blood_type' => $this->blood_type,
    //         'weight' => $this->weight,
    //         'height' => $this->height,

    //     ]);

    //     $query->andFilterWhere(['like', 'name', $this->name])
    //     ->andFilterWhere(['like', 'r_fullname', $this->r_fullname])
    //         ->andFilterWhere(['like', 'mother_name', $this->mother_name])
    //         ->andFilterWhere(['like', 'locality', $this->locality])
    //         ->andFilterWhere(['like', 'nearest_point', $this->nearest_point])
    //         ->andFilterWhere(['like', 'phone', $this->phone])
    //         ->andFilterWhere(['like', 'phone_kin', $this->phone_kin])
    //         ->andFilterWhere(['like', 'national_id', $this->national_id])
    //         ->andFilterWhere(['like', 'identity', $this->identity])
    //         ->andFilterWhere(['like', 'passport', $this->passport])
    //         ->andFilterWhere(['like', 'family_book_no', $this->family_book_no])
    //         ->andFilterWhere(['like', 'family_paper_no', $this->family_paper_no])
    //         ->andFilterWhere(['like', 'family_reg_no', $this->family_reg_no])
    //         ->andFilterWhere(['like', 'employer', $this->employer])
    //         ->andFilterWhere(['like', 'work_address', $this->work_address])
    //         ->andFilterWhere(['like', 'image', $this->image])
    //         ->andFilterWhere(['like', 'barcode', $this->barcode])
    //         ->andFilterWhere(['like', 'drawer_no', $this->drawer_no])
    //         ->andFilterWhere(['like', 'account', $this->account]);

    //     return $dataProvider;
    // }
    public function search($params, $additionalConditions = [])
{
    $query = Personal::find();

    // Add conditions that should always apply here

    $dataProvider = new ActiveDataProvider([
        'query' => $query,
    ]);

    $this->load($params);

    if (!$this->validate()) {
        // uncomment the following line if you do not want to return any records when validation fails
        // $query->where('0=1');
        return $dataProvider;
    }

    // Add condition for 'state' based on the scenario
    if (isset($additionalConditions['state'])) {
        $query->andFilterWhere(['state' => $additionalConditions['state']]);
    }
    
      // grid filtering conditions
        $query->andFilterWhere([
            'id' => $this->id,
            'personal_id' => $this->personal_id,
            'date_of_birth' => $this->date_of_birth,
            'city' => $this->city,
            'marital_status' => $this->marital_status,
            'gender' => $this->gender,
            'nationality' => $this->nationality,
            'job' => $this->job,
            'status' => $this->status,
            'office' => $this->office,
            'bank' => $this->bank,
            'branch' => $this->branch,
            'created_by' => $this->created_by,
            'updated_by' => $this->updated_by,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'residence' => $this->residence,
            'residence_reason' => $this->residence_reason,
            'chronic_diseases' => $this->chronic_diseases,
            'blood_type' => $this->blood_type,
            'weight' => $this->weight,
            'height' => $this->height,

        ]);

         $query->andFilterWhere(['like', 'name', $this->name])
        ->andFilterWhere(['like', 'r_fullname', $this->r_fullname])
            ->andFilterWhere(['like', 'mother_name', $this->mother_name])
            ->andFilterWhere(['like', 'locality', $this->locality])
            ->andFilterWhere(['like', 'nearest_point', $this->nearest_point])
            ->andFilterWhere(['like', 'phone', $this->phone])
            ->andFilterWhere(['like', 'phone_kin', $this->phone_kin])
            ->andFilterWhere(['like', 'national_id', $this->national_id])
            ->andFilterWhere(['like', 'identity', $this->identity])
            ->andFilterWhere(['like', 'passport', $this->passport])
            ->andFilterWhere(['like', 'family_book_no', $this->family_book_no])
            ->andFilterWhere(['like', 'family_paper_no', $this->family_paper_no])
            ->andFilterWhere(['like', 'family_reg_no', $this->family_reg_no])
            ->andFilterWhere(['like', 'employer', $this->employer])
            ->andFilterWhere(['like', 'work_address', $this->work_address])
            ->andFilterWhere(['like', 'image', $this->image])
            ->andFilterWhere(['like', 'barcode', $this->barcode])
            ->andFilterWhere(['like', 'drawer_no', $this->drawer_no])
            ->andFilterWhere(['like', 'account', $this->account]);

    return $dataProvider;
}

}
