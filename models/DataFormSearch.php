<?php

namespace app\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\DataForm;

/**
 * DataFormSearch represents the model behind the search form of `app\models\DataForm`.
 */
class DataFormSearch extends DataForm
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_form_data', 'id_form', 'id_registrasi', 'create_by', 'update_by'], 'integer'],
            [['data', 'create_time_at', 'update_time_at'], 'safe'],
            [['is_delete'], 'boolean'],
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
     * @param string|null $formName Form name to be used into `->load()` method.
     *
     * @return ActiveDataProvider
     */
    public function search($params, $formName = null)
    {
        $query = DataForm::find();

        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params, $formName);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }

        // grid filtering conditions
        $query->andFilterWhere([
            'id_form_data' => $this->id_form_data,
            'id_form' => $this->id_form,
            'id_registrasi' => $this->id_registrasi,
            'is_delete' => $this->is_delete,
            'create_by' => $this->create_by,
            'update_by' => $this->update_by,
            'create_time_at' => $this->create_time_at,
            'update_time_at' => $this->update_time_at,
        ]);

        $query->andFilterWhere(['ilike', 'data', $this->data]);
        $query->where("is_delete != '1'");
        return $dataProvider;
    }
}
