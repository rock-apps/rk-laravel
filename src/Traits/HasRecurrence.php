<?php

namespace Rockapps\RkLaravel\Traits;


use Carbon\Carbon;
use Illuminate\Support\Collection;
use Recurr\Exception\InvalidWeekday;
use Recurr\Recurrence;
use Recurr\Rule;
use Recurr\Transformer\ArrayTransformer;
use Recurr\Transformer\ArrayTransformerConfig;
use Rockapps\RkLaravel\Exceptions\ResourceException;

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

    public function createNextRecurrences(): Collection
    {
        $parent = $this;
        return $this->getNextRecurrences()
            ->each(function (self $model) use ($parent) {
                /*
                 * O loop só irá salvar os elementos filhos para disparar a função afterDuplicate
                 * Se disparar com o parent, vai duplicar a função afterDuplicate no pai
                 */
                if ($model->id !== $this->id) {
                    $model->beforeDuplicate($parent);
                    $model->save();
                    $model->afterDuplicate($parent);
                }
                return $model;
            });
    }

    /**
     * @return Collection|self[]
     * @throws InvalidWeekday
     */
    public function getNextRecurrences(): Collection
    {
        $fields = $this->getRecurrenceStructure();

        $rrule = $this->getRecurrenceRule();

        $transformer = new ArrayTransformer();

        $transformerConfig = new ArrayTransformerConfig();
        $transformerConfig->enableLastDayOfMonthFix();
        $transformer->setConfig($transformerConfig);

        $items = collect([]);
        $items->add($this); // Adiciona o próprio primeiro elemento
        $i = 0;
        foreach ($transformer->transform($rrule) as $recurrence) {
            $i++;
            if ($i === 1) {
                continue;
            }
            /** @var $recurrence Recurrence */
            /** @var self $replicate */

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
            $rule->setUntil(Carbon::parse($data['unit']));
        }


        return $rule;
    }

    public function afterDuplicate(self $parent): void
    {
        // Extender essa função para criar objetos filhos, enviar notificações, etc.
    }
    public function beforeDuplicate(self $parent): void
    {
        // Extender essa função para criar objetos filhos, enviar notificações, etc.
    }
}
