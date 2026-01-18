<?php

namespace app\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\Treatment;

/**
 * TreatmentSearch represents the model behind the search form of `app\models\Treatment`.
 */
class TreatmentSearch extends Treatment
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'personal', 'disability', 'has_complications', 'had_surgery_last_six_months', 'has_attending_doctor', 'takes_medications', 'has_chronic_conditions', 'had_firearm_accidents', 'had_previous_illness', 'received_treatment', 'created_by', 'updated_by'], 'integer'],
            [['complications_notes', 'surgery_notes', 'doctor_name', 'doctor_address', 'doctor_phone', 'attending_doctor_notes', 'medications_notes', 'chronic_conditions_notes', 'firearm_accidents_notes', 'previous_illness_notes', 'treatment_notes', 'notes', 'created_at', 'updated_at'], 'safe'],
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
    public function search($params)
    {
        $query = Treatment::find();

        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }

        // grid filtering conditions
        $query->andFilterWhere([
            'id' => $this->id,
            'personal' => $this->personal,
            'disability' => $this->disability,
            'has_complications' => $this->has_complications,
            'had_surgery_last_six_months' => $this->had_surgery_last_six_months,
            'has_attending_doctor' => $this->has_attending_doctor,
            'takes_medications' => $this->takes_medications,
            'has_chronic_conditions' => $this->has_chronic_conditions,
            'had_firearm_accidents' => $this->had_firearm_accidents,
            'had_previous_illness' => $this->had_previous_illness,
            'received_treatment' => $this->received_treatment,
            'created_by' => $this->created_by,
            'updated_by' => $this->updated_by,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ]);

        $query->andFilterWhere(['like', 'complications_notes', $this->complications_notes])
            ->andFilterWhere(['like', 'surgery_notes', $this->surgery_notes])
            ->andFilterWhere(['like', 'doctor_name', $this->doctor_name])
            ->andFilterWhere(['like', 'doctor_address', $this->doctor_address])
            ->andFilterWhere(['like', 'doctor_phone', $this->doctor_phone])
            ->andFilterWhere(['like', 'attending_doctor_notes', $this->attending_doctor_notes])
            ->andFilterWhere(['like', 'medications_notes', $this->medications_notes])
            ->andFilterWhere(['like', 'chronic_conditions_notes', $this->chronic_conditions_notes])
            ->andFilterWhere(['like', 'firearm_accidents_notes', $this->firearm_accidents_notes])
            ->andFilterWhere(['like', 'previous_illness_notes', $this->previous_illness_notes])
            ->andFilterWhere(['like', 'treatment_notes', $this->treatment_notes])
            ->andFilterWhere(['like', 'notes', $this->notes]);

        return $dataProvider;
    }
}
