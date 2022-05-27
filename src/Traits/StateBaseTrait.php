<?php


namespace Rockapps\RkLaravel\Traits;

use Illuminate\Container\EntryNotFoundException;
use Illuminate\Support\Str;
use Rockapps\RkLaravel\Exceptions\ResourceException;
use Rockapps\RkLaravel\Helpers\Label;
use Rockapps\RkLaravel\Models\ModelBase;
use Rockapps\RkLaravel\Models\User;
use SM\SMException;

/**
 * Esta trait não pode ficar na pasta STATES
 * o arquivo state-machine na pasta config varre os states daquela pasta
 */
trait StateBaseTrait
{

    /**
     * @param User $user
     * @return array
     * @noinspection PhpUndefinedFieldInspection
     * @noinspection PhpUnusedLocalVariableInspection
     * @noinspection PhpUndefinedVariableInspection
     */
    public function getNextStates($user = null): array
    {
        $transitions = collect((static::class)::$state_machine['transitions']);

        $next_states = [];
        foreach ($transitions as $transition => $values) {
            if (in_array($this->status, $values['from'], true)) {
                # Estender essa função caso utilize a validação de role
//                if ($user->hasRole(Constants::ROLE_USER) && in_array($values['to'], [self::STATUS_A])) {
                $next_states[] = self::getStatusInfo($values['to']);
//                }
            }
        }
        return $next_states;
    }

    /**
     * @param string $state
     * @param ModelBase|null $model
     * @return array
     */
    public static function getStatusInfo(string $state, $model = null): array
    {
        throw new ResourceException('É necessário extender essa função com os status do objeto');

//        $data = [self::STATUS_DRAFT => Label::build(self::STATUS_DRAFT, 'Rascunho'),];
//        if (array_key_exists($state, $data)) return $data[$state];
//        return Label::build($state, $state);


//        /** @var Checkpoint $checkpoint */
//        $config = ConfigOption::whereType(Constants::CHECKPOINT_STATUS)
//            ->where('short_name', $state)
//            ->firstOrFail();
//        $transform = $config->transform();
//        $transform['_url'] = "/checkpoints/$checkpoint->id/status/$state";
//        return $transform;
    }

    /**
     * @param User $user
     * @param string $transition
     * @return bool
     * @throws EntryNotFoundException
     * @throws SMException
     * @noinspection PhpUndefinedMethodInspection
     * @noinspection PhpUndefinedFieldInspection
     */
    public function applyAsUser(User $user, string $transition): bool
    {
        $allowed = false;
        $transition = Str::upper($transition);
        if (isset(self::$state_machine['allowed_states'])) {
            foreach (self::$state_machine['allowed_states'] as $role => $states) {
                if ($user->hasRole($role) && in_array($transition, $states, true)) {
                    $allowed = true;
                    break;
                }
            }
        } else {
            $allowed = true;
        }

        if (!$allowed) {
            throw new ResourceException("Você não possui permissão para utilizar este status ($transition).");
        }

        if (!$this->canApply($transition)) {
            throw new ResourceException("Este status não é permitido ($transition).");
        }

        return $this->apply($transition);
    }

}
