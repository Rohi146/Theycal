<?php

namespace App\Livewire;

use App\Models\YouTubeEmbed;
use Illuminate\Database\Eloquent\Builder;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Rappasoft\LaravelLivewireTables\DataTableComponent;

class VcardYoutubeembedTable extends LivewireTableComponent
{
    protected $model = YouTubeEmbed::class;

    public bool $showButtonOnHeader = true;
    public string $buttonComponent = 'vcards.youtube-embed.add-button';
    protected $listeners = ['refresh' => '$refresh', 'resetPageTable'];
    public $vcardId;

    public function mount($vcardId)
    {
        $this->vcardId = $vcardId;
        if (!$this->vcardId) {
            \Log::warning('VcardYoutubeembedTable: vcardId not set');
        }
    }

    public function configure(): void
    {
        $this->setPrimaryKey('id');
        $this->setPageName('vcard-youtube-embed-table');
        $this->setDefaultSort('created_at', 'desc');
        $this->setColumnSelectStatus(false);
        $this->setQueryStringDisabled();
        $this->resetPage('vcard-youtube-embed-table');
    }

    public function columns(): array
    {
        return [
            Column::make('Type', 'type')->view('vcards.youtube-embed.columns.type')->sortable(),
            Column::make('Embed Tag', 'embedtag')->view('vcards.youtube-embed.columns.embedtag')->sortable(),
            Column::make('Action', 'id')->view('vcards.youtube-embed.columns.action'),
        ];
    }

    public function builder(): Builder
    {
        if (!$this->vcardId) {
            return YouTubeEmbed::where('id', -1)->select('youtube_embeds.*'); // Empty result
        }
        return YouTubeEmbed::whereVcardId($this->vcardId)->select('youtube_embeds.*');
    }

    public function resetPageTable($pageName = 'vcard-youtube-embed-table')
    {
        $rowsPropertyData = $this->getRows()->toArray();
        $prevPageNum = $rowsPropertyData['current_page'] - 1;
        $prevPageNum = $prevPageNum > 0 ? $prevPageNum : 1;
        $pageNum = count($rowsPropertyData['data']) > 0 ? $rowsPropertyData['current_page'] : $prevPageNum;
        $this->setPage($pageNum, $pageName);
    }

    public function placeholder()
    {
        return view('lazy_loading.youtube-embed')->with(['message' => 'Loading YouTube embeds...']);
    }
}