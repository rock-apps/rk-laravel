<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Components\FormInput;

use Illuminate\Support\Carbon;
use Rockapps\RkLaravel\Exceptions\ResourceException;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentInterface;

class Date extends FormInputBase implements ComponentInterface
{
    use InputPlaceholderTrait;
    use InputAllowClearTrait;

    public array $range = [];

    public static function createDateTime($field, $label = null): self
    {
        /** @noinspection PhpIncompatibleReturnTypeInspection */
        return (new self($field))->setType('datetime')
            ->setPropsToInput('minuteStep', 10)
            ->setLabel($label);
    }

    public static function createDate($field, $label = null): self
    {
        /** @noinspection PhpIncompatibleReturnTypeInspection */
        return (new self($field))->setType('date')
            ->setLabel($label);
    }

    public static function createMonth($field, $label = null): self
    {
        /** @noinspection PhpIncompatibleReturnTypeInspection */
        return (new self($field))->setType('date')
            ->setLabel($label)
            ->setPropsToInput('picker', 'month')
            ->setPropsToInput('format','MM/YYYY');
    }

    public static function createDateTimeRange($field, $label = null): self
    {
        /** @noinspection PhpIncompatibleReturnTypeInspection */
        return (new self($field))->setType('datetime_range')
            ->setPropsToInput('minuteStep', 10)
            ->setLabel($label);
    }

    public static function createDateRange($field, $label = null): self
    {
        /** @noinspection PhpIncompatibleReturnTypeInspection */
        return (new self($field))->setType('date_range')
            ->setLabel($label);
    }

    public function addRange(string $label, Carbon $start, Carbon $end): self
    {
        if (!in_array($this->type, ['date_range', 'datetime_range'])) {
            throw new ResourceException('A função addRange só pode ser utilizada com date_range e datetime_range');
        }

        $this->range[] = [
            'label' => $label,
            'values' => [$start->format('Y-m-d'), $end->format('Y-m-d')]
        ];
        $this->range[] = [
            'label' => $label,
            'values' => [$start->format('Y-m-d'), $end->format('Y-m-d')]
        ];

        /** @noinspection PhpIncompatibleReturnTypeInspection */
        return $this->setPropsToInput('ranges', $this->range);
    }

    public function setDisabledFutureDates(Carbon $date, $format = 'Y-m-d H:i:s'): self
    {
        /** @noinspection PhpIncompatibleReturnTypeInspection */
        return $this->setPropsToInput('disable_future', $date->format($format));
    }

    public function setDisabledPastDates(Carbon $date, $format = 'Y-m-d H:i:s'): self
    {
        /** @noinspection PhpIncompatibleReturnTypeInspection */
        return $this->setPropsToInput('disable_past', $date->format($format));
    }

    /**
     * ->setPropsToInput('disabled_time_hours',[1,2,3,4,5,10,11,12,17,18])
     *
     * @param array $items
     * @return $this
     */
    public function setDisabledTimeHours(array $items = []): self
    {
        /** @noinspection PhpIncompatibleReturnTypeInspection */
        return $this->setPropsToInput('disabled_time_hours', $items);
    }

    /**
     * ->setPropsToInput('disabled_time_minutes',[1,2,3,4,5,6,7,8,9,11,12,13,14,15,16,17,18,19,21,22,23,24,25,26,7,28,29,31,32,33,34,35,36,37,38,39])
     *
     * @param array $items
     * @return $this
     */
    public function setDisabledTimeMinutes(array $items = []): self
    {
        /** @noinspection PhpIncompatibleReturnTypeInspection */
        return $this->setPropsToInput('disabled_time_minutes', $items);
    }

    /**
     * ->setPropsToInput('disabled_time_seconds',[1,2,3,4,5,10,11,12,17,18,19,20])
     *
     * @param array $items
     * @return $this
     */
    public function setDisabledTimeSeconds(array $items = []): self
    {
        /** @noinspection PhpIncompatibleReturnTypeInspection */
        return $this->setPropsToInput('disabled_time_seconds', $items);
    }

    public function setDefaultRanges(): self
    {
        return $this
            ->addRange('Este Mês', now()->day(1), now()->endOfMonth())
            ->addRange('Último Mês', now()->subMonth()->day(1), now()->subMonth()->endOfMonth());
    }

}
