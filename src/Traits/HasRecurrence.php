<?php

namespace Rockapps\RkLaravel\Traits;


use Carbon\Carbon;
use Illuminate\Support\Collection;
use Recurr\Exception\InvalidWeekday;
use Recurr\Recurrence;
use Recurr\Rule;
use Recurr\Transformer\ArrayTransformer;
use Recurr\Transformer\ArrayTransformerConfig;
use Recurr\Transformer\Constraint;
use Rockapps\RkLaravel\Exceptions\ResourceException;
use Rockapps\RkLaravel\Models\ModelBase;

trait HasRecurrence
{
    public function setRecurrenceField(array $data = []): array
    {
        $fields = $this->getRecurrenceStructure();

        $this->$fields['recurrence_field'] = [
            'freq' => $data['freq'] ?? null,
            'by_day' => $data['by_day'] ?? null,
            'until' => $data['until'] ?? null,
            'count' => $data['count'] ?? null,
            'recurrence_parent_id' => $data['recurrence_parent_id'] ?? null,
        ];
        return $this->$fields['recurrence_field'];
    }

    public function getRecurrenceStructure(): array
    {
        throw new ResourceException(
            'É necessário extender o método getRecurrenceStructure para utilizar a recorrência'
        );
        /** @noinspection PhpUnreachableStatementInspection */
        return [
            'start_field' => 'created_at',
            'end_field' => 'created_at',
            'recurrence_field' => 'recurrence',
        ];
    }

    public function createNextRecurrences(callable $recu_collec_func = null, ?Constraint $constraint = null): Collection
    {
        $parent = $this;
        return $this->getNextRecurrences($recu_collec_func, $constraint)
            ->each(function (self $model) use ($parent) {
                /*
                 * O loop só irá salvar os elementos filhos para disparar a função afterDuplicate
                 * Se disparar com o parent, vai duplicar a função afterDuplicate no pai
                 */
                if (!$model->id) {
//                if ($model->id !== $this->id) {
                    $model->beforeDuplicate($parent);
                    $model->save();
                    $model->afterDuplicate($parent);
                }
                return $model;
            });
    }

    /**
     *
     * Gera as próximas recorrências do objeto. Não são cria
     *
     * A função de verá ser chamada com o argumento
     *
     *  $transaction->getNextRecurrences(function (RecurrenceCollection $r) {
     *      return $r->endsBetween();
     *  });
     *
     * @param callable|null $recu_collec_func
     * @param Constraint|null $constraint
     * @return Collection
     * @throws InvalidWeekday
     */
    public function getNextRecurrences(callable $recu_collec_func = null, ?Constraint $constraint = null): Collection
    {
        $fields = $this->getRecurrenceStructure();

        $rrule = $this->getRecurrenceRule();

        $transformer = new ArrayTransformer();

        $transformerConfig = new ArrayTransformerConfig();
        $transformerConfig->enableLastDayOfMonthFix();
        $transformer->setConfig($transformerConfig);

//        if (!$constraint) {
//            $constraint = new Constraint\BetweenConstraint(now()->addYears(20), now()->subYears(20),1);
//        }

        $recurrenct_collection = $transformer->transform($rrule, $constraint);

        if ($recu_collec_func) {
            $recurrenct_collection = $recu_collec_func($recurrenct_collection);
        }

        $items = collect([]);
        $items->add($this); // Adiciona o próprio primeiro elemento
        $i = 0;

        foreach ($recurrenct_collection as $recurrence) {
            $i++;
            if ($i === 1) {
                continue;
            }
            /** @var $recurrence Recurrence */
            /** @var self|ModelBase $replicate */

            $default = config('database.default');
            $conns = config('database.connections');

            $query = self::whereJsonContains($fields['recurrence_field'] . '->parent_recurrence_id', $this->id);
            if ($conns[$default]['driver'] === 'sqlite') {
                $query = self::whereLike($fields['recurrence_field'], $this->id);
            }

            $exist_replica = $query
                ->where($fields['start_field'], $recurrence->getStart())
                ->where($fields['end_field'], $recurrence->getEnd())
                ->first();

            if ($exist_replica) {
                $items->add($exist_replica);
                continue;
            }

            $replicate = $this->replicate();
            if ($this->{$fields['start_field']}) {
                $replicate->{$fields['start_field']} = $recurrence->getStart();
            }
            if ($this->{$fields['end_field']}) {
                $replicate->{$fields['end_field']} = $recurrence->getEnd();
            }
            $replicate->{$fields['recurrence_field']} = [
                'parent_recurrence_id' => $this->id,
                'instance' => $i
            ];

            $items->add($replicate);
        }

        return $items;
    }

    public function getRecurrenceRule(): Rule
    {
        $fields = $this->getRecurrenceStructure();

        $data = $this->{$fields['recurrence_field']};

        $rule = (new Rule)
            ->setStartDate(Carbon::parse($this->{$fields['start_field']}))
            ->setEndDate(Carbon::parse($this->{$fields['end_field']}))
            ->setTimezone(config('app.timezone'));

        if (isset($data['freq'])) {
            $rule->setFreq($data['freq']);
        }
        if (isset($data['by_day'])) {
            $rule->setByDay($data['by_day']);
        }
        if (isset($data['by_month_day'])) {
            $rule->setByMonthDay($data['by_month_day']);
        }
        if (isset($data['by_month'])) {
            $rule->setByMonth($data['by_month']);
        }
        if (isset($data['count'])) {
            $rule->setCount($data['count']);
        }
        if (isset($data['until'])) {
            $rule->setUntil(Carbon::parse($data['until']));
        }


        return $rule;
    }

    public function beforeDuplicate(self $parent): void
    {
        // Extender essa função para criar objetos filhos, enviar notificações, etc.
    }

    public function afterDuplicate(self $parent): void
    {
        // Extender essa função para criar objetos filhos, enviar notificações, etc.
    }

    /**
     * Obtém todas as instâncias já geradas do objeto principal
     *
     * @return Collection
     */
    public function getRecurrenceInstances(): Collection
    {
        $fields = $this->getRecurrenceStructure();

        return self::whereJsonContains($fields['recurrence_field'] . '->parent_recurrence_id', $this->id)
            ->get();
    }

}
