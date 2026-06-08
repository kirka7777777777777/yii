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

    <p>
        <?= Html::a('Create Course', ['create'], ['class' => 'btn btn-success']) ?>
    </p>


    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            // 'id',
            // 'user_id',
            [
                'attribute' => 'cousre_name',
                'value' => static fn(Course $model) => $model->displayCousreName(),
            ],
            [
                'attribute' => 'payment_method',
                'value' => static fn(Course $model) => $model->displayPaymentMethod(),
            ],
            [
                'attribute' => 'status',
                'value' => static fn(Course $model) => $model->displayStatus(),
            ],
            [
                'attribute' => 'start_date',
                'format' => ['date', 'php:d.m.Y'],
            ],
            // [
            //     'class' => ActionColumn::className(),
            //     'urlCreator' => function ($action, Course $model, $key, $index, $column) {
            //         return Url::toRoute([$action, 'id' => $model->id]);
            //      }
            // ],
        ],
    ]); ?>


</div>
