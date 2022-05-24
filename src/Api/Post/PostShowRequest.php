<?php

namespace Rockapps\RkLaravel\Api\Post;

use Rockapps\RkLaravel\Api\RequestBase;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\Card;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\Divider;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\PageHeader;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\Typography;
use Rockapps\RkLaravel\Helpers\RkReactJs\Pages\CustomPage;
use Rockapps\RkLaravel\Helpers\RkReactJs\Pages\PageInterface;
use Rockapps\RkLaravel\Models\Post;
use Rockapps\RkLaravel\ReactPages\NotFoundPage;

class PostShowRequest extends RequestBase
{

    public function getPage(): PageInterface
    {
        $param = json_decode(\request()->query('params'));
        $p = Post::find($param ? $param->id:null);

        if (!$p) return NotFoundPage::create();

        return (new CustomPage($this->rules()))
            ->setPageHeader(PageHeader::create($p->title))
            ->addComponents([
                PageHeader::create($p->title, '', [], [], [], array_merge(PageHeader::STYLE, ['marginBottom' => '24px'])),
                Card::create([
                    Typography::createText($p->content)->setColsFullWidth(),
                    Divider::create(),
                    Typography::createText('Criado em: ' . $p->created_at->format('d/m/Y H:i'))->setColsMedium(),
                    Typography::createText('Atualizado em: ' . $p->updated_at->format('d/m/Y H:i'))->setColsMedium(),
                ], 'Comunicado')->setColsFullWidth()

//                File::createFileMultiple('medias_upload', 'Anexos'),
            ]);
    }



}
