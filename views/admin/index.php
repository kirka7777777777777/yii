<?php

use app\models\Course;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Courses';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="course-index">

    <h1><?= Html::encode($this->title) ?></h1>



    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            [
                'attribute' => 'cousre_name',
                'value' => static fn(Course $model) => $model->displayCousreName(),
            ],
            [
                'attribute' => 'payment_method',
                'value' => static fn(Course $model) => $model->displayPaymentMethod(),
            ],
            
            [
                'attribute' => 'start_date',
                'format' => ['date', 'php:d.m.Y'],
            ],
            [
                'attribute' => 'status',
                'format' => 'raw',
                'value' => function($model) {
                    return Html::beginForm(['update-status'], 'post') .
                    Html::hiddenInput('id', $model->id) .
                    Html::dropDownList('status', $model->status, app\models\Course::optsStatus()) .
                    Html::submitButton('Save') .
                    Html::endForm();
                }
            ],
        ],
    ]); ?>


</div>
