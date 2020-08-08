<?php

namespace Rockapps\RkLaravel\Api\Contact;

use Exception;
use Illuminate\Mail\Message;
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
        $emails = Parameter::getByKey(Constants::CONTACT_MAIL_TO)->value;
        $subject = Parameter::getByKey(Constants::CONTACT_MAIL_SUBJECT)->value;

        $user = \Auth::getUser();
        $type = $request->get('type');// => 'required|string',
        $comments = $request->get('comments');// => 'required|string',
        $data = $request->get('data');// => 'nullable|array',
        $data_line = "<ul>";
        foreach ($data as $k => $item) {
            $data_line .= "<li>$k: $item</li>";
        }
        $data_line .= "</ul>";

        $html = "Usuário: $user->name\n
            Usuário E-mail: $user->email
            Assunto: $type\n
            Comentários: $comments\n
            Dados Extras: $data_line\n
            ";

        foreach (explode(' ', $emails) as $email) {


            \Mail::raw($subject, function (Message $message) use ($email, $html, $subject) {
                $message->to($email)
                    ->subject($subject)
//                  ->from(..)
                    ->setBody($html, 'text/html');
            });

        }
        return $this->successResponse(['data' => 'ok']);

    }

}
