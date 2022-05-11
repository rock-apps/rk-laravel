<?php

namespace Rockapps\RkLaravel\Api\Develop;

use Dingo\Api\Http\Request;
use Exception;
use Rockapps\RkLaravel\Api\ControllerBase;
use Rockapps\RkLaravel\Events\ArtisanCommand\ArtisanCommandFinished;
use Rockapps\RkLaravel\Events\ArtisanCommand\ArtisanCommandStarted;
use Rockapps\RkLaravel\Helpers\Meta\MetaMessage;
use Rockapps\RkLaravel\Services\FakerService;

/**
 * @resource Artisan
 * @group Artisan
 *
 * Artisan API Requests
 */
class ArtisanController extends ControllerBase
{

    public function run(Request $request): \Illuminate\Http\JsonResponse
    {
        $command = $request->get('command');
        \Artisan::call($command);

        event(new ArtisanCommandStarted(\Auth::getUser(), $command));

        $output = collect([]);
        foreach (explode(PHP_EOL, \Artisan::output()) as $k => $line) {
            $output->add(['id' => $k, 'message' => $line]);
        }

        event(new ArtisanCommandFinished(\Auth::getUser(), $command, $output->toArray()));
        MetaMessage::addPopup('Execução Concluída', "Comando: $command",'success');

        return $this->showData($output);
    }

}
