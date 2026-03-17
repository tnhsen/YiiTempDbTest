<?php
// ไฟล์: app/views/test/create.php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = 'เพิ่มข้อมูลใหม่ (Add Data)';
?>

<div class="test-create">
    <h2 style="margin-bottom: 20px; font-family: sans-serif;"><?= Html::encode($this->title) ?></h2>

    <div class="test-form" style="background: #fff; padding: 20px; border: 1px solid #ddd; border-radius: 5px;">

        <?php $form = ActiveForm::begin(); ?>

        <div class="row">
            
            <div class="col-md-6">
                <?= $form->field($model, 'contact')->textInput(['maxlength' => true]) ?>
            </div>
        </div>

        <?= $form->field($model, 'address')->textInput([
            'maxlength' => true,
            'list' => 'address-list', 

        ]) ?>

        <datalist id="address-list">
            <?php foreach ($exsitingAddresses as $address): ?>
                <option value="<?= Html::encode($address) ?>">
            <?php endforeach; ?>
        </datalist>

        <div class="row">
            <div class="col-md-6">
                <?= $form->field($model, 'phone')->textInput(['maxlength' => true]) ?>
            </div>
            <div class="col-md-6">
                <?= $form->field($model, 'note')->textInput(['maxlength' => true]) ?>
            </div>
        </div>

        <div class="form-group" style="margin-top: 20px;">
            <?= Html::submitButton('บันทึกข้อมูล', ['class' => 'btn btn-success']) ?>
            <?= Html::a('ยกเลิก', ['index'], ['class' => 'btn btn-secondary']) ?>
        </div>

        <?php ActiveForm::end(); ?>

    </div>
</div>