<?php

namespace Rockapps\RkLaravel\Api\Develop;


use Rockapps\RkLaravel\Api\RequestBase;
use Rockapps\RkLaravel\Constants\Icons;
use Rockapps\RkLaravel\Constants\RkReactRedux;
use Rockapps\RkLaravel\Constants\RkReactRoutes;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\FormInput\Date;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\FormInput\Input;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\FormInput\Number;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\Button;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\PageHeader;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\Table;
use Rockapps\RkLaravel\Helpers\RkReactJs\Pages\IndexPage;
use Rockapps\RkLaravel\Helpers\RkReactJs\Pages\PageInterface;
use Rockapps\RkLaravel\Models\User;

class DevelopIndexRequest extends RequestBase
{
    public function getPage(): PageInterface
    {
        return (new IndexPage($this->rules()))
            ->setPageHeader(
                PageHeader::create("Index Page", "", [], [
                    Button::createButtonLink(
                        "Novo Item",
                        RkReactRoutes::PUSH_NOTIFICATION . "/store",
                        "primary",
                        Icons::PUSH_NOTIFICATION,
                        0
                    ),
                ])
            )
            ->setFormCard(true)
            ->setForm("/users", [], RkReactRedux::PUSH_NOTIFICATION)
            ->addComponents([
                Number::createInputId("id"),
                Input::createString('sequence_hash', 'Hash')
            ])->addComponentsExpandable([
                Date::createDateTime('field', 'Data')
            ])
            ->addTable(
                (new Table())
                    ->setActions([
                        Button::createButtonAction('/transactions-delete', 'DELETE', 'Yeah', ['per_page' => '10', null])
                            ->customize('Button DELETE', 'danger', 'trash', 0)
                            ->setColsMedium(6),
                        Button::createButtonAction('/transactions-post', 'POST', 'Yeah', ['per_page' => '10', null])
                            ->customize('Button POST'),
//                    Button::createButtonAction('/transactions-get','GET','Yeah',['per_page'=>'10',null])
//                    ->customize('Button GET'),
//                    Button::createButtonAction('/transactions-put','PUT','Yeah',['per_page'=>'10',null])
//                    ->customize('Button PUT'),
                    ], 'created_at', 'at')

                    ->setDraggable(User::class)
                    ->addColumnString('seq', 'sequence')
                    ->setOnClickLink(RkReactRoutes::PUSH_NOTIFICATION, "id")
                    ->addColumnLink("Cód.", "id", RkReactRoutes::PUSH_NOTIFICATION, "id")
                    ->addColumnCurrency("Valor", "value", 2, "R$")
                    ->addColumnString("Beneficiário / Pagador", "payee.name")
                    ->addColumnString("Tipo", "type")
                    ->addColumnString("Status", "status")
                    ->addColumnString("Nº da Parcela", "sequence_parc")
                    ->addColumnString("Total de Parcelas", "sequence_total")
                    ->addColumnString("Hash", "sequence_hash")
                    ->addColumnDate("Data estimada", "estimated_at", "DD/MM/YY")
                    ->addColumnDate("Data da execução", "executed_at", "DD/MM/YY")
            );
    }

    public function rules(): array
    {
        return [
            ###### REPLACE-INDEX-REQUEST-RULES-START ######
            'description' => 'nullable',
            'destination_id' => 'nullable|numeric',
            'destination_type' => 'nullable',
            'estimated_at' => 'nullable|date',
            'executed_at' => 'nullable|date',
            'method_id' => 'nullable|numeric',
            'origin_id' => 'nullable|numeric',
            'origin_type' => 'nullable',
            'payee_id' => 'nullable|numeric',
            'payee_name' => 'nullable',
            'payee_type' => 'nullable',
            'project_id' => 'nullable|numeric',
            'purchase_id' => 'nullable|numeric',
            'recurrence' => 'nullable',
            'recurrence_id' => 'nullable|numeric',
            'sequence_hash' => 'nullable',
            'sequence_parc' => 'nullable|numeric',
            'sequence_total' => 'nullable|numeric',
            'status' => 'nullable',
            'type' => 'nullable',
            'value' => 'nullable|numeric',
            'medias_upload' => 'nullable|array',
            ###### REPLACE-INDEX-REQUEST-RULES-END ######
        ];
    }
}
