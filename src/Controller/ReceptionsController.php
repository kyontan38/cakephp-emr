<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\I18n\Date;
use Cake\I18n\DateTime;
use Cake\I18n\Time;

/**
 * Receptions Controller
 *
 * @property \App\Model\Table\ReceptionsTable $Receptions
 */
class ReceptionsController extends AppController
{
    /**
     * 本日の受付一覧を表示する
     *
     * @return \Cake\Http\Response|null|void 
     */
    public function index()
    {
        // 本日の日付を取得する
        $today = Date::today();

        // 本日の受付情報を患者情報と一緒に取得する
        $query = $this->Receptions->find()
            ->contain(['Patients'])
            ->where([
                'Receptions.reception_date' => $today,
            ])
            ->orderBy([
                'Receptions.reception_time' => 'ASC',
                'Receptions.id' => 'ASC',
            ]);
        
        // ページネーションを設定する
        $receptions = $this->paginate($query);

        // Viewに受付情報と本日の日付を渡す
        $this->set(compact('receptions', 'today'));
    }

    /**
     * 新規受付を登録する
     *
     * @return \Cake\Http\Response|null|void 
     */
    public function add()
    {
        // 空の受付Entityを作成する
        $reception = $this->Receptions->newEmptyEntity();

        // POSTリクエストの場合は受付登録を行う
        if ($this->request->is('post')) {
            
            // 現在の日時を取得する
            $now = DateTime::now('Asia/Tokyo');

            // フォームからの入力値とシステム管理項目を設定する
            $data = [
                'patient_id' => $this->request->getData('patient_id'),
                'remarks' => $this->request->getData('remarks'),
                'reception_date' => new Date($now->format('Y-m-d')),
                'reception_time' => new Time($now->format('H:i:s')),
                'status' => 'waiting',
            ];

            // システム側で設定した受付日時・ステータスのみ
            // 一括代入の制限を一時的に解除する
            $reception = $this->Receptions->patchEntity(
                $reception,
                $data,
                [
                    'accessibleFields' => [
                        'reception_date' => true,
                        'reception_time' => true,
                        'status' => true,
                    ],
                ]
            );

            // 入力値にエラーがない場合のみ登録処理を行う
            if (!$reception->hasErrors()) {

                // 有効な患者であるか確認する
                $isActivePatient = $this->Receptions->Patients->exists([
                    'id' => $reception->patient_id,
                    'is_active' => true,
                ]);

                // 同一患者の重複受付を確認する
                $isDuplicate = $this->Receptions->exists([
                    'patient_id' => $reception->patient_id,
                    'reception_date' => $reception->reception_date,
                    'status IN' => ['waiting', 'in_progress'],
                ]);

                if (!$isActivePatient) {
                    $this->Flash->error('受付できない患者です。');
                } elseif ($isDuplicate) {
                    $this->Flash->error('この患者はすでに受付されています。');
                } elseif ($this->Receptions->save($reception)) {
                    $this->Flash->success('受付登録が完了しました。');
                    return $this->redirect(['action' => 'index']);
                } else {
                    $this->Flash->error('受付登録に失敗しました。');
                }
            } else {
                $this->Flash->error('入力内容を確認してください。');
            }
        }

        // 有効な患者のみ取得する
        $patients = $this->Receptions->Patients
            ->find(
                'list',
                keyField: 'id',
                valueField: function ($patient) {
                    return $patient->patient_number . ' - ' . $patient->name;
                }
            )
            ->where([
                'Patients.is_active' => true,
            ])
            ->orderBy([
                'Patients.patient_number' => 'ASC',
            ])
            ->all();
        // Viewに受付情報と患者一覧を渡す
        $this->set(compact('reception', 'patients'));
    }

    /**
     * 全受付履歴の表示・日付検索
     * 
     * @return \Cake\Http\Response|null|void
     */
    public function history()
    {
        // 検索フォームから指定された日付を取得する
        $searchDate = $this->request->getQuery('reception_date', '');

        // 患者情報と受付情報を取得する
        $query = $this->Receptions->find()
            ->contain(['Patients']);
        
        // 日付が指定されている場合は検索条件を追加する
        if ($searchDate !== '') {
            // 日付の形式と実在する日付であることを確認する
            if (
                is_string($searchDate) &&
                preg_match('/^(\d{4})-(\d{2})-(\d{2})$/D', $searchDate, $matches) &&
                checkdate((int)$matches[2], (int)$matches[3], (int)$matches[1])
            ) {
                $query->where([
                    'Receptions.reception_date' => $searchDate,
                ]);
            } else {
                $this->Flash->error('正しい日付を指定してください。');
                return $this->redirect(['action' => 'history']);
            }
        }

        // 受付日時の新しい順に並び替える
        $query->orderBy([
            'Receptions.reception_date' => 'DESC',
            'Receptions.reception_time' => 'DESC',
            'Receptions.id' => 'DESC',
        ]);

        // ページネーションを設定する
        $receptions = $this->paginate($query, [
            'limit' => 20,
        ]);

        // Viewに受付履歴と検索条件を渡す
        $this->set(compact('receptions', 'searchDate'));
    }

    /**
     * 受付ステータスを変更する
     * 
     * @param string|null $id 受付ID
     * @return \Cake\Http\Response|null
     */
    public function updateStatus($id = null)
    {
        // POSTリクエストのみ許可する
        $this->request->allowMethod(['post']);

        // 対象の受付情報を取得する
        $reception = $this->Receptions->get($id);

        // 変更先のステータスを取得する
        $newStatus = $this->request->getData('status');

        // 許可するステータス遷移を定義する
        $allowedTransitions = [
            'waiting' => ['in_progress', 'cancelled'],
            'in_progress' => ['completed'],
            'completed' => [],
            'cancelled' => [],
        ];

        // 現在の状態から変更可能か確認する
        $currentStatus = $reception->status;

        if (!in_array(
            $newStatus,
            $allowedTransitions[$currentStatus] ?? [], true
        )) {
            $this->Flash->error('許可されていないステータス変更です。');
            return $this->redirect(['action' => 'index']);
        }

        // ステータスを更新する
        // Entityの一括代入制限を維持するため、直接設定する
        $reception->status = $newStatus;

        // データベースに保持する
        if ($this->Receptions->save($reception)) {
            $this->Flash->success('受付ステータスを更新しました。'); 
        } else {
            $this->Flash->error('受付ステータスの更新に失敗しました。');
        }

        // 本日の受付一覧へ戻る
        return $this->redirect(['action' => 'index']);
    }
    
}
