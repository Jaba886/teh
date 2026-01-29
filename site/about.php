<?php

/** @var yii\web\View $this */

use yii\helpers\Html;

$this->title = 'О техникуме';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="site-about">

    <title>Изменение цвета фона</title>
    <style>
        body {
            background-color: white;
        }
        /* Единый стиль для всех изображений */
        .specialty-image {
            width: 100%;
            height: 250px; /* Фиксированная высота */
            object-fit: cover; /* Обрезает изображение, сохраняя пропорции */
            max-width: 400px;
            border-radius: 8px;
        }
    </style>

<body>
    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        Специальности, на которые можно поступить в нашем техникуме.
    </p>

    <div class="container">
        <div class="row">
            <div class="col-lg-4 mb-3 text-center">
                <h2>18.02.09 Переработка нефти и газа</h2>
                </br>
                <p></p>
                <div class="text-center my-4">
                    <?= \yii\helpers\Html::img('https://cdn2.postupi.online/images/images328x182/20/750.jpg',
                        [
                            'class' => 'specialty-image img-fluid',
                        ]) ?>
                </div>
                <p><a></a></p>
            </div>
            <div class="col-lg-4 mb-3 text-center">
                <h2>09.02.07 Информационные системы и программирование</h2>
                </br>
                <p></p>
                <div class="text-center my-4">
                    <?= \yii\helpers\Html::img('/assets/4.jpg',
                        [
                            'class' => 'specialty-image img-fluid',
                        ]) ?>
                </div>
            </div>
            <div class="col-lg-4 mb-3 text-center">
                <h2>13.02.13 Техническая эксплуатация и обслуживание электрического и электромеханического (по отраслям)</h2>
                </br>
                <p></p>
                <div class="text-center my-4">
                    <?= \yii\helpers\Html::img('/assets/5.jpg',
                        [
                            'class' => 'specialty-image img-fluid',
                        ]) ?>
                </div>
            </div>
        </div>
        <div class="row"> 
            <div class="col-lg-4 mb-3 text-center">
                <h2>15.02.17
                    Монтаж, техническое обслуживание, эксплуатация и ремонт промышленного оборудования (по отраслям)</h2>
                </br>
                <p></p>
                <div class="text-center my-4">
                    <?= \yii\helpers\Html::img('/assets/6.jpg',
                        [
                            'class' => 'specialty-image img-fluid',
                        ]) ?>
                </div>
                <p><a></a></p>
            </div>
            <div class="col-lg-4 mb-3 text-center">
                <h2>18.02.14 Химическая технология производства химических соединений</h2>
                </br>
                <p></p>
                <div class="text-center my-4">
                    <?= \yii\helpers\Html::img('/assets/7.jpg',
                    [
                            'class' => 'specialty-image img-fluid',
                        ]) ?>
                </div>
            </div>
            <div class="col-lg-4 mb-3 text-center">
                <h2>21.02.03 Сооружение и эксплуатация газонефтепроводов и газонефтехранилищ</h2>
                <p></p>
                <div class="text-center my-4">
                    <?= \yii\helpers\Html::img('https://landing.spmi.ru/sites/default/files/styles/740x400/public/img_harakteristika_profil/DOL_3673_2.jpg?itok=Lh-pD72x',
                        [
                            'class' => 'specialty-image img-fluid',
                        ]) ?>
                </div>
            </div>
        </div> 
    </div>
</div>
