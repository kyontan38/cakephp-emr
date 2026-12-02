<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Receptions Model
 *
 * @property \App\Model\Table\PatientsTable&\Cake\ORM\Association\BelongsTo $Patients
 *
 * @method \App\Model\Entity\Reception newEmptyEntity()
 * @method \App\Model\Entity\Reception newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\Reception> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Reception get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\Reception findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\Reception patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\Reception> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\Reception|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\Reception saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\Reception>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Reception>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Reception>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Reception> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Reception>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Reception>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Reception>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Reception> deleteManyOrFail(iterable $entities, array $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class ReceptionsTable extends Table
{
    /**
     * Initialize method
     *
     * @param array<string, mixed> $config The configuration for the Table.
     * @return void
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('receptions');
        $this->setDisplayField('status');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Patients', [
            'foreignKey' => 'patient_id',
            'joinType' => 'INNER',
        ]);
    }

    /**
     * Default validation rules.
     *
     * @param \Cake\Validation\Validator $validator Validator instance.
     * @return \Cake\Validation\Validator
     */
    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->integer('patient_id')
            ->notEmptyString('patient_id');

        $validator
            ->date('reception_date')
            ->requirePresence('reception_date', 'create')
            ->notEmptyDate('reception_date');

        $validator
            ->time('reception_time')
            ->requirePresence('reception_time', 'create')
            ->notEmptyTime('reception_time');

        $validator
            ->scalar('status')
            ->maxLength('status', 30)
            ->inList('status', [
                'waiting',      // 診察待ち
                'in-progress',  // 診察中
                'completed',    // 診察完了
                'cancelled',    // 受付取消
            ], '無効な受付ステータスです。')
            ->notEmptyString('status');

        $validator
            ->scalar('remarks')
            ->allowEmptyString('remarks');

        return $validator;
    }

    /**
     * Returns a rules checker object that will be used for validating
     * application integrity.
     *
     * @param \Cake\ORM\RulesChecker $rules The rules object to be modified.
     * @return \Cake\ORM\RulesChecker
     */
    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add($rules->existsIn(['patient_id'], 'Patients'), ['errorField' => 'patient_id']);

        return $rules;
    }
}
