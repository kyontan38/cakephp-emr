<?php
/**
 * 新規受付画面
 * 
 * 登録済みの患者を選択し、受付情報を登録する。
 * 受付日時と初期ステータスはController側で自動設定する。
 * 
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Reception $reception
 * @var iterable $patients
 */
?>

<div class="receptions-add">
    <!-- ページタイトル -->
    <div class="page-header">
        <h2>新規受付</h2>
    </div>

    <!-- 新規受付フォーム -->
    <div class="patient-form">
        <?= $this->Form->create($reception) ?>
        <div class="form-grid">
            <!-- 受付対象の患者を選択 -->
            <div class="form-group form-group-wide">
                <?= $this->Form->control('patient_id', [
                    'label' => '患者選択',
                    'type' => 'select',
                    'options' => $patients,
                    'empty' => '患者を選択してください',
                    'required' => true,
                ]) ?>
            </div>
            <!-- 受付日時についての案内 -->
            <div class="form-group form-group-wide">
                <div class="reception-info">
                    <strong>受付日時</strong>
                    <p>
                        受付日・受付時刻は登録時にシステムが自動的に記録します。
                    </p>
                </div>
            </div>
            <!-- 初期ステータス -->
            <div class="form-group form-group-wide">
                <div class="reception-info">
                    <strong>受付ステータス</strong>
                    <p>診察待ち（自動設定）</p>
                </div>
            </div>
            <!-- 受付時の備考 -->
            <div class="form-group form-group-wide">
                <?= $this->Form->control('remarks', [
                    'label' => '備考',
                    'type' => 'textarea',
                    'rows' => 4,
                    'placeholder' => '受付時の連絡事項などを入力してください',
                ]) ?>
            </div>
        </div>
        <!-- 操作ボタン -->
        <div class="form-actions">
            <?= $this->Form->button('受付登録', [
                'class' => 'button',
                'type' => 'submit',
            ]) ?>
            <?= $this->Html->link(
                'キャンセル',
                ['action' => 'index'],
                ['class' => 'button button-secondary']
            ) ?>
        </div>
        <?= $this->Form->end() ?>
    </div>
</div>