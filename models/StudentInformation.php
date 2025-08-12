<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "{{%student_information}}".
 *
 * @property int $student_id
 * @property string $applicant_number
 * @property int $user_id
 * @property string|null $last_name
 * @property string|null $first_name
 * @property string|null $middle_name
 * @property string|null $suffix
 * @property string|null $date_of_birth
 * @property string|null $gender
 * @property string|null $civil_status
 * @property string|null $citizenship
 * @property string|null $religion
 * @property string|null $contact_number
 * @property string|null $email_address
 * @property string|null $home_address
 * @property string|null $barangay
 * @property string|null $city_municipality
 * @property string|null $province
 * @property string|null $zip_code
 * @property string|null $guardian_name
 * @property string|null $guardian_contact
 * @property string|null $emergency_contact_name
 * @property string|null $emergency_contact_number
 * @property string $date_created
 * @property string $choice1
 * @property string $choice2
 * @property string $choice3
 * @property string $standing
 */
class StudentInformation extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%student_information}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['last_name', 'first_name', 'middle_name', 'suffix', 'date_of_birth', 'gender', 'civil_status', 'citizenship', 'religion', 'contact_number', 'email_address', 'home_address', 'barangay', 'city_municipality', 'province', 'zip_code', 'guardian_name', 'guardian_contact', 'emergency_contact_name', 'emergency_contact_number'], 'default', 'value' => null],
            [[  'date_created', 'choice1'], 'required'],
            [['user_id'], 'integer'],
            [['date_of_birth', 'date_created','user_id','applicant_number'], 'safe'],
            [['home_address'], 'string'],
            [['applicant_number', 'civil_status', 'contact_number', 'guardian_contact', 'emergency_contact_number', 'standing'], 'string', 'max' => 20],
            [['last_name', 'first_name', 'middle_name', 'barangay', 'city_municipality', 'province'], 'string', 'max' => 50],
            [['suffix', 'gender', 'zip_code'], 'string', 'max' => 10],
            [['citizenship', 'religion'], 'string', 'max' => 30],
            [['email_address', 'guardian_name', 'emergency_contact_name'], 'string', 'max' => 100],
            [['choice1', 'choice2', 'choice3'], 'string', 'max' => 25],
            //[['barangay', 'citizenship', 'city_municipality'], 'unique', 'targetAttribute' => ['barangay', 'citizenship', 'city_municipality']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'student_id' => Yii::t('app', 'Student ID'),
            'applicant_number' => Yii::t('app', 'Applicant Number'),
            'user_id' => Yii::t('app', 'User ID'),
            'last_name' => Yii::t('app', 'Last Name'),
            'first_name' => Yii::t('app', 'First Name'),
            'middle_name' => Yii::t('app', 'Middle Name'),
            'suffix' => Yii::t('app', 'Suffix'),
            'date_of_birth' => Yii::t('app', 'Date Of Birth'),
            'gender' => Yii::t('app', 'Gender'),
            'civil_status' => Yii::t('app', 'Civil Status'),
            'citizenship' => Yii::t('app', 'Citizenship'),
            'religion' => Yii::t('app', 'Religion'),
            'contact_number' => Yii::t('app', 'Contact Number'),
            'email_address' => Yii::t('app', 'Email Address'),
            'home_address' => Yii::t('app', 'Home Address'),
            'barangay' => Yii::t('app', 'Barangay'),
            'city_municipality' => Yii::t('app', 'City Municipality'),
            'province' => Yii::t('app', 'Province'),
            'zip_code' => Yii::t('app', 'Zip Code'),
            'guardian_name' => Yii::t('app', 'Guardian Name'),
            'guardian_contact' => Yii::t('app', 'Guardian Contact'),
            'emergency_contact_name' => Yii::t('app', 'Emergency Contact Name'),
            'emergency_contact_number' => Yii::t('app', 'Emergency Contact Number'),
            'date_created' => Yii::t('app', 'Date Created'),
            'choice1' => Yii::t('app', 'Choice1'),
            'choice2' => Yii::t('app', 'Choice2'),
            'choice3' => Yii::t('app', 'Choice3'),
            'standing' => Yii::t('app', 'Standing'),
        ];
    }

}
