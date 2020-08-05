<?php

namespace Rockapps\RkLaravel\Api\Contact;

use Exception;
use Rockapps\RkLaravel\Api\ControllerBase;
use Rockapps\RkLaravel\Constants\Constants;
use Rockapps\RkLaravel\Models\Parameter;

/**
 * @group Cotnact
 *
 * Contact API Requests
 */
class ContactController extends ControllerBase
{
    /**
     * Send New COntact Message by Mail
     *
     * @param ContactSendRequest $request
     * @return \Illuminate\Http\JsonResponse
     * @throws Exception
     * @transformerCollection \Rockapps\RkLaravel\Transformers\CommentTransformer
     */
    public function sendMail(ContactSendRequest $request)
    {
        $emails = Parameter::getByKey(Constants::CONTACT_MAIL_TO);

        $emails->value;
        $request->get('type');// => 'required|string',
        $request->get('comments');// => 'required|string',
        $request->get('data');// => 'nullable|array',

        return $this->successResponse(['data' => 'ok']);

    }

}
