<?php

namespace app\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\Disability;

/**
 * DisabilitySearch represents the model behind the search form of `app\models\Disability`.
 */
class DisabilitySearch extends Disability
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'personal', 'disability_type', 'swear', 'disability_percent', 'category_type', 'war', 'created_by', 'updated_by'], 'integer'],
            [['disability_descr', 'disability_data', 'reason_it', 'where_it', 'note', 'created_at', 'updated_at'], 'safe'],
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
        $query = Disability::find();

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
            'disability_type' => $this->disability_type,
            'disability_data' => $this->disability_data,
            'swear' => $this->swear,
            'disability_percent' => $this->disability_percent,
            'category_type' => $this->category_type,
            'war' => $this->war,
            'created_by' => $this->created_by,
            'updated_by' => $this->updated_by,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ]);

        $query->andFilterWhere(['like', 'disability_descr', $this->disability_descr])
            ->andFilterWhere(['like', 'reason_it', $this->reason_it])
            ->andFilterWhere(['like', 'where_it', $this->where_it])
            ->andFilterWhere(['like', 'note', $this->note]);

        return $dataProvider;
    }
}
