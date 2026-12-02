<?php
/**
 * 本日の受付一覧画面
 * 
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Reception> $receptions
 * @var \Cake\I18n\Date $today
 */

// 受付ステータスの日本語表示
$statusLabels = [
    'waiting' => '診察待ち',
    'in_progress' => '診察中',
    'completed' => '診察終了',
    'cancelled' => '受付取消',
];
?>

<div class="receptions-index">
    <!-- ページタイトル -->
    <div class="page-header">
        <h2>本日の受付一覧</h2>
    </div>
    <!-- 受付日 -->
    <p class="reception-date">
        受付日：<?= h($today->format('Y年m月d日')) ?>
    </p>
    <!-- 操作ボタン -->
    <div class="form-actions">
        <?= $this->Html->link(
            '新規受付',
            ['action' => 'add'],
            ['class' => 'button']
        ) ?>
        <?= $this->Html->link(
            '受付履歴',
            ['action' => 'history'],
            ['class' => 'button button-secondary']
        ) ?>
    </div>
    <!-- 本日の受付一覧 -->
    <div class="reception-list">
        <table class="reception-table">
            <thead>
                <tr>
                    <th>受付時刻</th>
                    <th>患者番号</th>
                    <th>患者氏名</th>
                    <th>性別</th>
                    <th>生年月日</th>
                    <th>受付状況</th>
                    <th>備考</th>
                    <th>操作</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($receptions as $reception): ?>
                    <tr>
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
                        <!-- 生年月日 -->
                        <td>
                            <?= h($reception->patient->birth_date->format('Y/m/d')) ?>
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
                        <!-- 操作 -->
                        <td>
                            <?php if ($reception->status === 'waiting'): ?>
                                <?= $this->Form->postLink(
                                    '診察開始',
                                    [
                                        'action' => 'updateStatus',
                                        $reception->id,
                                    ],
                                    [
                                        'data' => [
                                            'status' => 'in_progress',
                                        ],
                                        'confirm' => '診察を開始しますか？',
                                        'class' => 'button',
                                    ]
                                ) ?>
                                <?= $this->Form->postLink(
                                    '受付取消',
                                    [
                                        'action' => 'updateStatus',
                                        $reception->id,
                                    ],
                                    [
                                        'data' => [
                                            'status' => 'cancelled',
                                        ],
                                        'confirm' => 'この受付を取り消しますか？',
                                        'class' => 'button button-secondary',
                                    ]
                                ) ?>
                            <?php elseif ($reception->status === 'in_progress'): ?>
                                <?= $this->Form->postLink(
                                    '診察終了',
                                    [
                                        'action' => 'updateStatus',
                                        $reception->id,
                                    ],
                                    [
                                        'data' => [
                                            'status' => 'completed',
                                        ],
                                        'confirm' => '診察を終了しますか？',
                                        'class' => 'button'
                                    ]
                                ) ?>
                            <?php else: ?>
                                ー
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <!-- 受付情報が存在しない場合 -->
                <?php if (count($receptions) === 0): ?>
                    <tr>
                        <td colspan="8" style="text-align: center;">
                            本日の受付情報はありません。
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