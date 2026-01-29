<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\Students $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="students-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'Имя')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'Фамилия')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'Рост')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'Дата_рождения')->textInput() ?>

    <?= $form->field($model, 'Группа')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'Средний_балл')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'Стипендия')->textInput(['maxlength' => true]) ?>

   

    <?php ActiveForm::end(); ?>

</div>
