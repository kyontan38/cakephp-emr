<?php
/**
 * 全受付履歴・日付検索画面
 * 
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Reception> $receptions
 * @var string $searchDate
 */

// 受付ステータスの日本語表示
$statusLabels = [
    'waiting' => '診察待ち',
    'in_progress' => '診察中',
    'completed' => '診察終了',
    'cancelled' => '受付取消',
];
?>

<div class="receptions-history">
    <!-- ページタイトル -->
    <div class="page-header">
        <h2>受付履歴</h2>
    </div>
    <!-- 画面操作ボタン -->
    <div class="form-actions">
        <?= $this->Html->link(
            '本日の受付一覧',
            ['action' => 'index'],
            ['class' => 'button button-secondary']
        ) ?>
        <?= $this->Html->link(
            '新規受付',
            ['action' => 'add'],
            ['class' => 'button']
        ) ?>
    </div>
    <!-- 日付検索フォーム -->
    <div class="reception-search">
        <?= $this->Form->create(null, [
            'type' => 'get',
            'url' => ['action' => 'history'],
        ]) ?>
        <div class="form-group">
            <?= $this->Form->control('reception_date', [
                'label' => '受付日',
                'type' => 'date',
                'value' => $searchDate,
                'required' => false,
            ]) ?>
        </div>
        <div class="form-actions">
            <?= $this->Form->button('検索', [
                'class' => 'button',
                'type' => 'submit',
            ]) ?>
            <?= $this->Html->link(
                'クリア',
                ['action' => 'history'],
                ['class' => 'button button-secondary']
            ) ?>
        </div>
        <?= $this->Form->end() ?>
    </div>
    <!-- 受付履歴一覧 -->
    <div class="reception-list">
        <table class="reception-table">
            <thead>
                <tr>
                    <th>受付日</th>
                    <th>受付時刻</th>
                    <th>患者番号</th>
                    <th>患者氏名</th>
                    <th>性別</th>
                    <th>受付状況</th>
                    <th>備考</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($receptions as $reception): ?>
                    <tr>
                        <!-- 受付日 -->
                        <td>
                            <?= h($reception->reception_date->format('Y/m/d')) ?>
                        </td>
                        <!-- 受付時刻 -->
                        <td>
                            <?= h($reception->reception_time->format('H:i')) ?>
                        </td>
                        <!-- 患者番号 -->
                        <td>
                            <?= h($reception->patient->patient_number) ?>
                        </td>
                        <!-- 患者氏名 -->
                        <td>
                            <?= h($reception->patient->name) ?>
                        </td>
                        <!-- 性別 -->
                        <td>
                            <?= h($reception->patient->gender) ?>
                        </td>
                        <!-- 受付ステータス -->
                        <td>
                            <span class="reception-status status-<?= h($reception->status) ?>">
                                <?= h($statusLabels[$reception->status] ?? '不明') ?>
                            </span>
                        </td>
                        <!-- 備考 -->
                        <td>
                            <?= h($reception->remarks ?? '') ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <!-- 受付履歴が存在しない場合 -->
                <?php if (count($receptions) === 0): ?>
                    <tr>
                        <td colspan="7" style="text-align: center;">
                            該当する受付履歴はありません。
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <!-- ページネーション -->
    <div class="paginator">
        <?= $this->Paginator->prev('前へ') ?>
        <?= $this->Paginator->numbers() ?>
        <?= $this->Paginator->next('次へ') ?>
    </div>
</div>