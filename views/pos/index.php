<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
?>

<div class="pos-container" style="max-width:600px;margin:auto;padding:30px;background:#f8f8f8;border-radius:10px;">
    <h2 style="text-align:center;">Supermarket POS</h2>
    <?php $form = ActiveForm::begin(['method' => 'post']); ?>
        <div style="margin-bottom:20px;">
            <?= $form->field($model, 'barcode')->textInput(['autofocus' => true, 'placeholder' => 'Scan Barcode','style'=>'font-size:22px;height:40px']) ?>
        </div>
        <div>
            <?= Html::submitButton('Add to Cart', ['class' => 'btn btn-success', 'style' => 'font-size:20px;width:100%;']) ?>
        </div>
    <?php ActiveForm::end(); ?>

    <div style="margin-top:40px;">
        <h3>Your Cart</h3>
        <!-- Here you will loop cart items; list each item, quantity, price -->
        <!-- Example row: -->
        <!-- <div class="cart-row" style="padding:10px 0;border-bottom:1px solid #ddd;">Product Name x Qty ... Price</div> -->
        <!-- Show total below: -->
        <div style="font-size:22px;font-weight:bold;margin-top:20px;">Total: KSH 0.00</div>
        <div style="display:flex;gap:10px;margin-top:30px;">
            <?= Html::a('Complete Sale', ['complete'], ['class' => 'btn btn-primary','style'=>'font-size:20px;flex:1;']) ?>
            <?= Html::a('Clear Cart', ['clear'], ['class' => 'btn btn-danger','style'=>'font-size:20px;flex:1;']) ?>
        </div>
    </div>
</div>
