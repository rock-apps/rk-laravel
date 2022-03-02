<?php


namespace Rockapps\RkLaravel\Traits;

use Rockapps\RkLaravel\Exceptions\ResourceException;
use Rockapps\RkLaravel\Helpers\Label;
use Rockapps\RkLaravel\Models\User;

/**
 * Esta trait não pode ficar na pasta STATES
 * o arquivo state-machine na pasta config varre os states daquela pasta
 */
trait StateBaseTrait
{

    /**
     * @param User $user
     * @return array
     */
    public function getNextStates($user = null)
    {
        $transitions = collect(get_called_class()::$state_machine['transitions']);

        $next_states = [];
        foreach ($transitions as $transition => $values) {
            if (in_array($this->status, $values['from'])) {
                # Estender essa função caso utilize a validação de role
//                if ($user->hasRole(Constants::ROLE_USER) && in_array($values['to'], [self::STATUS_A])) {
                $next_states[] = self::getStatusInfo($values['to']);
//                }
            }
        }
        return $next_states;
    }

    public static function getStatusInfo(string $state): array
    {
        if (true) throw new ResourceException('É necessário extender essa função com os status do objeto');

        $data = [
//            self::STATUS_DRAFT => Label::build(self::STATUS_DRAFT, 'Rascunho'),
        ];

        if (array_key_exists($state, $data)) return $data[$state];

        return Label::build($state, $state);
    }


}
