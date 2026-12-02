<?php
/**
 * CakePHP(tm) : Rapid Development Framework (https://cakephp.org)
 * Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 *
 * Licensed under The MIT License
 * For full copyright and license information, please see the LICENSE.txt
 * Redistributions of files must retain the above copyright notice.
 *
 * @copyright     Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 * @link          https://cakephp.org CakePHP(tm) Project
 * @since         0.10.0
 * @license       https://opensource.org/licenses/mit-license.php MIT License
 * @var \App\View\AppView $this
 */

$cakeDescription = 'CakePHP: the rapid development php framework';
?>
<!DOCTYPE html>
<html>
<head>
    <?= $this->Html->charset() ?>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>
        <?= $cakeDescription ?>:
        <?= $this->fetch('title') ?>
    </title>
    <?= $this->Html->meta('icon') ?>

    <?= $this->Html->css(['normalize.min', 'milligram.min', 'fonts', 'cake', 'emr']) ?>

    <?= $this->fetch('meta') ?>
    <?= $this->fetch('css') ?>
    <?= $this->fetch('script') ?>
</head>
<body>
    <?php 
    // Authenticationプラグインからログイン中のユーザー情報を取得
    $identify = $this->getRequest()->getAttribute('identity');

    // 現在アクセスしているコントローラーを取得
    $currentController = $this->getRequest()->getParam('controller');
    ?>
    <header class="emr-header">
        <div class="emr-header-title">
            <a href="<?= $this->Url->build('/') ?>">宮野クリニック 電子カルテ</a>
        </div>
        <div class="emr-header-user">
            <?php if ($identify): ?>
                <span>ログインユーザー：<?= h($identify->get('name')) ?></span>
                <?= $this->Html->link(
                    'ログアウト',
                    ['controller' => 'Users', 'action' => 'logout'],
                    ['class' => 'logout-link']
                ) ?>
            <?php else: ?>
                ログインユーザー：未ログイン
            <?php endif; ?>
        </div>
    </header>
    <div class="emr-layout">
        <aside class="emr-sidebar">
            <nav class="emr-menu">
                <!-- ホーム -->
                <?= $this->Html->link(
                    'ホーム',
                    '/',
                    [
                        'class' => $currentController === 'Pages' ? 'active' : ''
                    ]
                ) ?>
                <!-- 患者管理 -->
                <?= $this->Html->link(
                    '患者管理',
                    ['controller' => 'Patients', 'action' => 'index'],
                    [
                        'class' => $currentController === 'Patients' ? 'active' : ''
                    ]
                ) ?>
                <!-- 受付管理 -->
                <?= $this->Html->link(
                    '受付管理',
                    ['controller' => 'Receptions', 'action' => 'index'],
                    [
                        'class' => $currentController === 'Receptions' ? 'active' : ''
                    ]
                ) ?>
                <!-- 診察 -->
                <a href="#">診察</a>
                <!-- 予約管理 -->
                <a href="#">予約管理</a>
            </nav>
        </aside>
        <main class="emr-main">
            <?= $this->Flash->render() ?>
            <?= $this->fetch('content') ?>
        </main>
    </div>
    <footer>
    </footer>
</body>
</html>
