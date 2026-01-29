<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\StudentsSearch $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="students-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'id') ?>

    <?= $form->field($model, 'Имя') ?>

    <?= $form->field($model, 'Фамилия') ?>

    <?= $form->field($model, 'Рост') ?>

    <?= $form->field($model, 'Дата_рождения') ?>

    <?php // echo $form->field($model, 'Группа') ?>

    <?php // echo $form->field($model, 'Средний_балл') ?>

    <?php // echo $form->field($model, 'Стипендия') ?>



    <?php ActiveForm::end(); ?>

</div>
