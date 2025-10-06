<?php

namespace App\Livewire;

use App\Models\FacebookEmbed;
use Illuminate\Database\Eloquent\Builder;
use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Illuminate\Support\Str;

class VcardFacebookEmbedTable extends LivewireTableComponent
{
    protected $model = FacebookEmbed::class;

    public bool $showButtonOnHeader = true;

    public string $buttonComponent = 'vcards.facebook-embed.add-button';

    protected $listeners = ['refresh' => '$refresh', 'resetPageTable'];

    public $vcardId;

    public function configure(): void
    {
        $this->setPrimaryKey('id');
        $this->setPageName('vcard-facebook-embed-table');
        $this->setDefaultSort('created_at', 'desc');
        $this->setColumnSelectStatus(false);
        $this->setQueryStringDisabled();
        $this->resetPage('vcard-facebook-embed-table');

        $this->setThAttributes(function (Column $column) {
            if ($column->isField('id')) {
                return [
                    'class' => 'd-flex justify-content-center',
                ];
            }
            return [];
        });
    }

    public function columns(): array
    {
        return [
            Column::make(__('messages.common.type'), 'type')->view('vcards.facebook-embed.columns.type')->sortable()->searchable(function (Builder $query, $input) {
                if (Str::contains('post', Str::lower($input))) {
                    return $query->where('type', FacebookEmbed::TYPE_POST);
                } elseif (Str::contains('video', Str::lower($input))) {
                    return $query->where('type', FacebookEmbed::TYPE_VIDEO);
                } else {
                    return $query->where('type', null);
                }
            }),
            Column::make(__('messages.common.EmbedTag'), 'embedtag')->view('vcards.facebook-embed.columns.embedtag')->sortable(),
            Column::make(__('messages.common.action'), 'id')->view('vcards.facebook-embed.columns.action'),
        ];
    }

    public function builder(): Builder
    {
        return FacebookEmbed::whereVcardId($this->vcardId)->select('facebook_embeds.*');
    }

    public function resetPageTable($pageName = 'vcard-facebook-embed-table')
    {
        $rowsPropertyData = $this->getRows()->toArray();
        $prevPageNum = $rowsPropertyData['current_page'] - 1;
        $prevPageNum = $prevPageNum > 0 ? $prevPageNum : 1;
        $pageNum = count($rowsPropertyData['data']) > 0 ? $rowsPropertyData['current_page'] : $prevPageNum;

        $this->setPage($pageNum, $pageName);
    }

    public function placeholder()
    {
        return view('lazy_loading.facebook-embed');
    }
}