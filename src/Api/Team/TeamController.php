<?php

namespace Rockapps\RkLaravel\Api\Team;

use DB;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;
use Rockapps\RkLaravel\Api\ControllerBase;
use Rockapps\RkLaravel\Models\Team;

/**
 * @group Team
 *
 * Team API Requests
 */
class TeamController extends ControllerBase
{
    /**
     * Get All Team
     *
     * @param TeamIndexRequest $request
     * @return JsonResponse
     * @throws ValidationException
     * @transformerCollection \Rockapps\RkLaravel\Transformers\TeamTransformer
     */
    public function index(TeamIndexRequest $request)
    {
        $teams = Team::filter($request->all())
            ->get();
        return $this->showAll($teams);
    }

    /**
     * Create new Team
     *
     * Create a new Team description
     *
     * @param TeamSaveRequest $request
     * @return JsonResponse
     * @throws Exception
     * @transformer \Rockapps\RkLaravel\Transformers\TeamTransformer
     */
    public function store(TeamSaveRequest $request)
    {
        DB::beginTransaction();
        $user = \Auth::getUser();

        $team = new Team($request->except('medias_upload'));
        $team->save();
        $team->users()->sync($request->get('users'));
        $this->addMedias($team, $request->get('medias_upload'));
        DB::commit();

        return $this->showOne($team, 201);
    }

    /**
     * Get specific Team
     *
     * @transformer \Rockapps\RkLaravel\Transformers\TeamTransformer
     * @queryParam Team required The id of the Team.
     * @param int $id
     * @return JsonResponse
     */
    public function show($id)
    {
        /** @varTeam$team */
        $team = Team::filter()->findOrFail($id);
        return $this->showOne($team, 200);
    }

    /**
     * Update Team
     *
     * @transformer \Rockapps\RkLaravel\Transformers\TeamTransformer
     * @queryParam Team required The id of the Team.
     * @param TeamSaveRequest $request
     * @param int $id
     * @return JsonResponse
     * @throws Exception
     */
    public function update(TeamSaveRequest $request, $id)
    {
        DB::beginTransaction();
        /** @var Team $team */
        $team = Team::filter()->findOrFail($id);
        $team->fill($request->except('medias_upload'));
        $team->save();
        $team->users()->sync($request->get('users'));
        $this->addMedias($team, $request->get('medias_upload'));
        DB::commit();

        return $this->showOne($team, 200);
    }

    /**
     * Delete Team
     *
     * @param int $id
     * @queryParam Team required The id of the Team.
     * @return JsonResponse
     * @urlParam Team required Team ID
     * @throws Exception
     */
    public function destroy($id)
    {
        /** @varTeam$team */
        $team = Team::filter()->findOrFail($id);
        $team->delete();

        return $this->successDelete();
    }

}
