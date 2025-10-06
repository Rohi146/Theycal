<?php

namespace App\Livewire;

use App\Models\Template;
use Illuminate\Database\Eloquent\Builder;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Rappasoft\LaravelLivewireTables\DataTableComponent;

class TemplateTable extends LivewireTableComponent
{
    protected $model = Template::class;

    public $sortByName = null;
    public $sortByUsage = null;

    public function configure(): void
    {
        $this->setPrimaryKey('id');
        $this->setPageName('Template-table');
        $this->setDefaultSort('id', 'asc');
        $this->setColumnSelectStatus(false);
        $this->setQueryStringStatus(false);
        $this->resetPage('Template-table');

        $this->setThAttributes(function (Column $column) {
            if ($column->isField('used_count')) {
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
            Column::make(__('messages.common.name'), 'name')
                ->view('vcards.templates.columns.name')
                ->sortable()
                ->searchable(),
            Column::make(__('messages.vcards_template.used_count'), 'id')
                ->view('vcards.templates.columns.count')
                ->sortable()
        ];
    }

    public function builder(): Builder
    {
        $query = Template::with(['vcards', 'media'])->select('templates.*');

        // Apply Name Sorting (A-Z or Z-A)
        if ($this->sortByName) {
            $query->orderBy('name', $this->sortByName);
        }

        // Apply Usage Sorting (Most Used or Least Used)
        if ($this->sortByUsage) {
            if ($this->sortByUsage === 'most') {
                $query->orderByDesc('used_count');
            } elseif ($this->sortByUsage === 'least') {
                $query->orderBy('used_count');
            }
        }

        return $query;
    }

    // Function to update filters dynamically
    public function changeFilter($filter, $value)
    {
        if ($filter == 'name') {
            $this->sortByName = $value ?: null;
        }
        if ($filter == 'used_count') {
            $this->sortByUsage = $value ?: null;
        }
    }

    public function placeholder()
    {
        return view('lazy_loading.without-listing-skelecton');
    }
}