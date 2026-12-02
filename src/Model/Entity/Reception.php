<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Reception Entity
 *
 * @property int $id
 * @property int $patient_id
 * @property \Cake\I18n\Date $reception_date
 * @property \Cake\I18n\Time $reception_time
 * @property string $status
 * @property string|null $remarks
 * @property \Cake\I18n\DateTime $created
 * @property \Cake\I18n\DateTime $modified
 *
 * @property \App\Model\Entity\Patient $patient
 */
class Reception extends Entity
{
    /**
     * 一括代入の許可設定
     * 
     * システム側で管理する項目については、
     * 外部からの意図しない一括代入を防止する。
     * 
     * @var array<string, bool>
     */
    protected array $_accessible = [
        '*' => false,

        'id' => false,              // 受付ID
        'patient_id' => true,       // 患者ID
        'reception_date' => false,  // 受付日
        'reception_time' => false,  // 受付時刻
        'status' => false,          // 受付ステータス
        'remarks' => true,          // 備考
        'created' => false,         // 作成日時
        'modified' => false,        // 更新日時
        'patient' => false,         // 関連する患者情報
    ];
}
