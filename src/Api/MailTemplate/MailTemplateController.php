<?php

namespace Rockapps\RkLaravel\Api\MailTemplate;

use DB;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;
use Rockapps\RkLaravel\Api\ControllerBase;
use Rockapps\RkLaravel\Models\MailTemplate;

/**
 * @group MailTemplate
 *
 * MailTemplate API Requests
 */
class MailTemplateController extends ControllerBase
{
    /**
     * Get All MailTemplate
     *
     * @param MailTemplateIndexRequest $request
     * @return JsonResponse
     * @throws ValidationException
     * @transformerCollection \Rockapps\RkLaravel\Transformers\MailTemplateTransformer
     */
    public function index(MailTemplateIndexRequest $request)
    {
        $mail_templates = MailTemplate::filter($request->all())->get();
        return $this->showAll($mail_templates);
    }

    /**
     * Create new MailTemplate
     *
     * Create a new MailTemplate description
     *
     * @param MailTemplateSaveRequest $request
     * @return JsonResponse
     * @throws Exception
     * @transformer \Rockapps\RkLaravel\Transformers\MailTemplateTransformer
     */
    public function store(MailTemplateSaveRequest $request)
    {
        DB::beginTransaction();
        $user = \Auth::getUser();

        $mail_template = new MailTemplate($request->except('medias_upload'));
        $mail_template->save();
        $this->addMedias($mail_template, $request->get('medias_upload'));
        DB::commit();

        return $this->showOne($mail_template, 201);
    }

    /**
     * Get specific MailTemplate
     *
     * @transformer \Rockapps\RkLaravel\Transformers\MailTemplateTransformer
     * @queryParam MailTemplate required The id of the MailTemplate.
     * @param int $id
     * @return JsonResponse
     */
    public function show($id)
    {
        /** @varMailTemplate$mail_template */
        $mail_template = MailTemplate::filter()->findOrFail($id);
        return $this->showOne($mail_template, 200);
    }

    /**
     * Update MailTemplate
     *
     * @transformer \Rockapps\RkLaravel\Transformers\MailTemplateTransformer
     * @queryParam MailTemplate required The id of the MailTemplate.
     * @param MailTemplateSaveRequest $request
     * @param int $id
     * @return JsonResponse
     * @throws Exception
     */
    public function update(MailTemplateSaveRequest $request, $id)
    {
        DB::beginTransaction();
        /** @var MailTemplate $mail_template */
        $mail_template = MailTemplate::filter()->findOrFail($id);
        $mail_template->fill($request->except('medias_upload'));
        $mail_template->save();
        $this->addMedias($mail_template, $request->get('medias_upload'));
        DB::commit();

        return $this->showOne($mail_template, 200);
    }

    /**
     * Delete MailTemplate
     *
     * @param int $id
     * @queryParam MailTemplate required The id of the MailTemplate.
     * @return JsonResponse
     * @urlParam MailTemplate required MailTemplate ID
     * @throws Exception
     */
    public function destroy($id)
    {
        /** @varMailTemplate$mail_template */
        $mail_template = MailTemplate::filter()->findOrFail($id);
        $mail_template->delete();

        return $this->successDelete();
    }

}
