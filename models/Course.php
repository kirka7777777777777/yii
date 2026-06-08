<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "course".
 *
 * @property int $id
 * @property int $user_id
 * @property string $cousre_name
 * @property string $start_date
 * @property string $payment_method
 * @property string $status
 *
 * @property Review[] $reviews
 * @property User $user
 */
class Course extends \yii\db\ActiveRecord
{

    /**
     * ENUM field values
     */
    const COUSRE_NAME_OAIP = 'oaip';
    const COUSRE_NAME_OWD = 'owd';
    const COUSRE_NAME_OPBD = 'opbd';
    const PAYMENT_METHOD_CARD = 'card';
    const PAYMENT_METHOD_TRANSACTION = 'transaction';
    const STATUS_NEW = 'new';
    const STATUS_IN_PROGRESS = 'in_progress';
    const STATUS_COMPLETED = 'completed';

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'course';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['user_id'],'default', 'value'=> Yii::$app->user->identity->id],
            [['cousre_name', 'start_date', 'payment_method'], 'required'],
            [['user_id'], 'integer'],
            [['cousre_name', 'payment_method', 'status'], 'string'],
            [['start_date'], 'safe'],
            ['cousre_name', 'in', 'range' => array_keys(self::optsCousreName())],
            ['payment_method', 'in', 'range' => array_keys(self::optsPaymentMethod())],
            [['status'], 'default', 'value' => 'new' ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'user_id' => 'User ID',
            'cousre_name' => 'Cousre Name',
            'start_date' => 'Start Date',
            'payment_method' => 'Payment Method',
            'status' => 'Status',
        ];
    }

    /**
     * Gets query for [[Reviews]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getReviews()
    {
        return $this->hasMany(Review::class, ['course_id' => 'id']);
    }

    /**
     * Gets query for [[User]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUser()
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }


    /**
     * column cousre_name ENUM value labels
     * @return string[]
     */
    public static function optsCousreName()
    {
        return [
            self::COUSRE_NAME_OAIP => 'Оаип',
            self::COUSRE_NAME_OWD => 'Овд',
            self::COUSRE_NAME_OPBD => 'Опбд',
        ];
    }

    /**
     * column payment_method ENUM value labels
     * @return string[]
     */
    public static function optsPaymentMethod()
    {
        return [
            self::PAYMENT_METHOD_CARD => 'Картой',
            self::PAYMENT_METHOD_TRANSACTION => 'Переводом',
        ];
    }

    /**
     * column status ENUM value labels
     * @return string[]
     */
    public static function optsStatus()
    {
        return [
            self::STATUS_NEW => 'Новая',
            self::STATUS_IN_PROGRESS => 'Обучение в процессе',
            self::STATUS_COMPLETED => 'ЗАВЕРШЕНО',
        ];
    }

    /**
     * @return string
     */
    public function displayCousreName()
    {
        return self::optsCousreName()[$this->cousre_name];
    }

    /**
     * @return bool
     */
    public function isCousreNameOaip()
    {
        return $this->cousre_name === self::COUSRE_NAME_OAIP;
    }

    public function setCousreNameToOaip()
    {
        $this->cousre_name = self::COUSRE_NAME_OAIP;
    }

    /**
     * @return bool
     */
    public function isCousreNameOwd()
    {
        return $this->cousre_name === self::COUSRE_NAME_OWD;
    }

    public function setCousreNameToOwd()
    {
        $this->cousre_name = self::COUSRE_NAME_OWD;
    }

    /**
     * @return bool
     */
    public function isCousreNameOpbd()
    {
        return $this->cousre_name === self::COUSRE_NAME_OPBD;
    }

    public function setCousreNameToOpbd()
    {
        $this->cousre_name = self::COUSRE_NAME_OPBD;
    }

    /**
     * @return bool
     */
    /**
     * @return string
     */
    public function displayPaymentMethod()
    {
        return self::optsPaymentMethod()[$this->payment_method];
    }

    /**
     * @return bool
     */
    public function isPaymentMethodCard()
    {
        return $this->payment_method === self::PAYMENT_METHOD_CARD;
    }

    public function setPaymentMethodToCard()
    {
        $this->payment_method = self::PAYMENT_METHOD_CARD;
    }

    /**
     * @return bool
     */
    public function isPaymentMethodTransaction()
    {
        return $this->payment_method === self::PAYMENT_METHOD_TRANSACTION;
    }

    public function setPaymentMethodToTransaction()
    {
        $this->payment_method = self::PAYMENT_METHOD_TRANSACTION;
    }

    /**
     * @return bool
     */
    
    /**
     * @return bool
     */
   
    /**
     * @return string
     */
    public function displayStatus()
    {
        return self::optsStatus()[$this->status];
    }

    /**
     * @return bool
     */
    public function isStatusNew()
    {
        return $this->status === self::STATUS_NEW;
    }

    public function setStatusToNew()
    {
        $this->status = self::STATUS_NEW;
    }

    /**
     * @return bool
     */
    public function isStatusInprogress()
    {
        return $this->status === self::STATUS_IN_PROGRESS;
    }

    public function setStatusToInprogress()
    {
        $this->status = self::STATUS_IN_PROGRESS;
    }

    /**
     * @return bool
     */
    public function isStatusCompleted()
    {
        return $this->status === self::STATUS_COMPLETED;
    }

    public function setStatusToCompleted()
    {
        $this->status = self::STATUS_COMPLETED;
    }

    /**
     * @return bool
     */
   
}
