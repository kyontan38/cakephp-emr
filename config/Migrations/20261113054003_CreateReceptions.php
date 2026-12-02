<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class CreateReceptions extends BaseMigration
{
    /**
     * 受付管理テーブルを作成する
     */
    public function change(): void
    {
        $table = $this->table('receptions');

        $table
            // 患者ID（patientsテーブルと関連付け）
            ->addColumn('patient_id', 'integer', [
                'null' => false,
            ])

            // 受付日
            ->addColumn('reception_date', 'date', [
                'null' => false,
            ])

            // 受付時刻
            ->addColumn('reception_time', 'time', [
                'null' => false,
            ])

            // 受付ステータス
            ->addColumn('status', 'string', [
                'limit' => 30,
                'default' => 'waiting',
                'null' => false,
            ])

            // 受付時の備考
            ->addColumn('remarks', 'text', [
                'null' => true,
            ])

            // 作成日時
            ->addColumn('created', 'datetime', [
                'null' => false,
            ])

            // 更新日時
            ->addColumn('modified', 'datetime', [
                'null' => false,
            ])

            // 患者IDと受付日で検索するためのインデックス
            ->addIndex(['patient_id', 'reception_date'])

            // patientsテーブルへの外部キー制約
            ->addForeignKey(
                'patient_id',
                'patients',
                'id',
                [
                    'delete' => 'RESTRICT',
                    'update' => 'CASCADE',
                ]
            )

            // テーブル作成
            ->create();
    }
}
