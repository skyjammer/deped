<?php

namespace app\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\StudentInformation;

/**
 * StudentInformationSearch represents the model behind the search form of `app\models\StudentInformation`.
 */
class StudentInformationSearch extends StudentInformation
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['student_id', 'user_id'], 'integer'],
            [['applicant_number', 'last_name', 'first_name', 'middle_name', 'suffix', 'date_of_birth', 'gender', 'civil_status', 'citizenship', 'religion', 'contact_number', 'email_address', 'home_address', 'barangay', 'city_municipality', 'province', 'zip_code', 'guardian_name', 'guardian_contact', 'emergency_contact_name', 'emergency_contact_number', 'date_created', 'choice1', 'choice2', 'choice3', 'standing'], 'safe'],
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
        $query = StudentInformation::find();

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
            'student_id' => $this->student_id,
            'user_id' => $this->user_id,
            'date_of_birth' => $this->date_of_birth,
            'date_created' => $this->date_created,
        ]);

        $query->andFilterWhere(['like', 'applicant_number', $this->applicant_number])
            ->andFilterWhere(['like', 'last_name', $this->last_name])
            ->andFilterWhere(['like', 'first_name', $this->first_name])
            ->andFilterWhere(['like', 'middle_name', $this->middle_name])
            ->andFilterWhere(['like', 'suffix', $this->suffix])
            ->andFilterWhere(['like', 'gender', $this->gender])
            ->andFilterWhere(['like', 'civil_status', $this->civil_status])
            ->andFilterWhere(['like', 'citizenship', $this->citizenship])
            ->andFilterWhere(['like', 'religion', $this->religion])
            ->andFilterWhere(['like', 'contact_number', $this->contact_number])
            ->andFilterWhere(['like', 'email_address', $this->email_address])
            ->andFilterWhere(['like', 'home_address', $this->home_address])
            ->andFilterWhere(['like', 'barangay', $this->barangay])
            ->andFilterWhere(['like', 'city_municipality', $this->city_municipality])
            ->andFilterWhere(['like', 'province', $this->province])
            ->andFilterWhere(['like', 'zip_code', $this->zip_code])
            ->andFilterWhere(['like', 'guardian_name', $this->guardian_name])
            ->andFilterWhere(['like', 'guardian_contact', $this->guardian_contact])
            ->andFilterWhere(['like', 'emergency_contact_name', $this->emergency_contact_name])
            ->andFilterWhere(['like', 'emergency_contact_number', $this->emergency_contact_number])
            ->andFilterWhere(['like', 'choice1', $this->choice1])
            ->andFilterWhere(['like', 'choice2', $this->choice2])
            ->andFilterWhere(['like', 'choice3', $this->choice3])
            ->andFilterWhere(['like', 'standing', $this->standing]);

        return $dataProvider;
    }
}
