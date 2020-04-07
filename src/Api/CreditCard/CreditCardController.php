<?php

namespace App\Api\V1\Controllers;

use App\Api\V1\Requests\CreditCardIndexRequest;
use App\Api\V1\Requests\CreditCardSaveRequest;
use App\Models\CreditCard;
use App\Transformers\CreditCardTransformer;
use Auth;
use DB;
use Exception;
use Illuminate\Http\JsonResponse;

/**
 * @resource CreditCard
 * @group CreditCards
 *
 * CreditCard API Requests
 */
class CreditCardController extends ApiController
{
    /**
     * Get All CreditCards
     *
     * @transformerCollection \App\Transformers\CreditCardTransformer
     * @param CreditCardIndexRequest $request
     * @return JsonResponse
     * @authenticated
     */
    public function index(CreditCardIndexRequest $request)
    {
        $user = Auth::getUser();

        if ($user->isAdmin()) {
            $creditCards = CreditCard::query()->filter($request->all())->get();
        } else {
            $creditCards = CreditCard::query()
                ->where('payable_id', $user->id)
                ->get();
        }

        return $this->showAll($creditCards);
    }

    /**
     * Create new CreditCard
     *
     * Create a new creditCard description
     *
     * @transformer \App\Transformers\CreditCardTransformer
     * @authenticated
     * @param CreditCardSaveRequest $request
     * @return JsonResponse
     * @throws Exception
     */
    public function store(CreditCardSaveRequest $request)
    {
        $data = $request->all(['holder_name', 'number', 'expiration_date', 'cvv', 'default']);
        $user = Auth::getUser();

        if ($user->isAdmin()) {
            $user_id = $request->get('user_id');
        } else {
            $user_id = $user->id;
        }

        $creditCard = CreditCard::createWithPagarMe($data['holder_name'], $data['number'], $data['expiration_date'], $data['cvv'], $user_id, $data['default']);

        return $this->showOne($creditCard, 201);
    }

    /**
     * Get specific CreditCard
     *
     * @authenticated
     * @transformer \App\Transformers\CreditCardTransformer
     * @queryParam id required The id of the creditCard.
     * @param int $id
     * @return JsonResponse
     */
    public function show($id)
    {
        /** @var CreditCard $creditCard */
        $user = Auth::getUser();
        $query = CreditCard::query()->where('id', $id);
        if (!$user->isAdmin()) {
            $query->ofPayable($user->id);
        }

        $creditCard = $query->get()->first();

        if (!$creditCard) CreditCard::throwNotFound();

        return $this->showOne($creditCard, 200);
    }

    /**
     * Delete CreditCard
     *
     * @authenticated
     * @queryParam id required The id of the creditCard.
     * @param int $id
     * @return JsonResponse
     * @throws Exception
     * @response { "message" : "ok" }
     */
    public function destroy($id)
    {
        /** @var CreditCard $creditCard */
        $user = Auth::getUser();
        $query = CreditCard::query()->where('id', $id);
        if (!$user->isAdmin()) {
            $query->ofPayable($user->id);
        }

        $creditCard = $query->get()->first();

        if (!$creditCard) CreditCard::throwNotFound();

        $creditCard->delete();

        return $this->successDelete();
    }

    /**
     * Set default credit card
     *
     * Cliente define o cartão de crédito parão para transações
     *
     * @authenticated
     * @transformer \App\Transformers\CreditCardTransformer
     * @queryParam id required The id of the order.
     * @param int $id
     * @return JsonResponse
     * @throws Exception
     */
    public function setDefault($id)
    {
        DB::beginTransaction();
        /** @var CreditCard $card */
        $user = Auth::getUser();

        $card = CreditCard::query()
            ->where('id', $id)
            ->where('payable_id', $user->id)
            ->get()->first();

        if (!$card) {
            CreditCard::throwNotFound('Cartão não encontrado para o cliente');
        }

        $card->setDefault();

        DB::commit();
        return $this->showOne($card, 200, CreditCardTransformer::class);
    }

}
