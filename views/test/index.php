<?php
use yii\helpers\Html;
use yii\widgets\LinkPager;

$this->title = 'DATABASE';
?>

<div class="test-index">

    

    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h2 style="margin-bottom: 0; font-family: sans-serif;"><?= Html::encode($this->title) ?></h2>
        
        <?= Html::a('Fetch data', ['sync'], [
            'class' => 'btn btn-primary',
        ]) ?>
        <?= Html::a('Clear data', ['clear'], [
            'class' => 'btn btn-secondary',
        ]) ?>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-striped table-hover" style="background-color: #fff;">
            <thead style="background-color: #f8f9fa;">
                <tr>
                    <th>ID</th>
                    <th>ADDRESS</th>
                    <th>CONTACT</th>
                    <th>PHONE</th>
                    <th>NOTE</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $models = $dataProvider->getModels(); 
                ?>

                <?php if (!empty($models)): ?>
                    <?php foreach ($models as $model): ?>
                        <tr>
                            <td><?= Html::encode($model->id) ?></td>
                            <td><?= Html::encode($model->address) ?></td>
                            <td><?= Html::encode($model->contact) ?></td>
                            <td><?= Html::encode($model->phone) ?></td>
                            <td style="color: #6c757d;">
                                <?= Html::encode($model->note ?: '-') ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" style="text-align: center; padding: 20px; color: red;">
                            ไม่พบข้อมูลในระบบ
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="pagination-wrapper" style="margin-top: 15px;">
        <?= LinkPager::widget([
            'pagination' => $dataProvider->pagination,
            'options' => ['class' => 'pagination justify-content-center'],
        ]); ?>
    </div>

</div>