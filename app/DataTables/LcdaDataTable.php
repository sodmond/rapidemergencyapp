<?php

namespace App\DataTables;

use App\Models\Lcda;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class LcdaDataTable extends DataTable
{
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->addColumn('action', function ($row) {
                $editUrl = route('settings.lcdas.edit', $row->id);
                $name = json_encode($row->name);

                return '<div class="btn-group">'
                    . '<a href="' . $editUrl . '" class="btn bg-gradient-dark btn-sm" title="Edit"><i class="material-icons">edit</i></a>'
                    . '&nbsp;<button onclick="deleteRecord(' . $row->id . ', ' . $name . ')" class="btn bg-gradient-danger btn-sm" title="Delete"><i class="material-icons">delete</i></button>'
                    . '</div>';
            })
            ->editColumn('status', function ($row) {
                $class = $row->status ? 'success' : 'secondary';
                $label = $row->status ? 'Active' : 'Inactive';

                return '<span class="badge badge-sm bg-gradient-' . $class . '">' . $label . '</span>';
            })
            ->rawColumns(['status', 'action'])
            ->setRowId('id');
    }

    public function query(Lcda $model): QueryBuilder
    {
        return $model->newQuery()->with(['city', 'city.state']);
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('lcdas-table')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->orderBy(0)
            ->selectStyleSingle()
            ->buttons([
                Button::make('excel'),
                Button::make('csv'),
                Button::make('pdf'),
                Button::make('print'),
                Button::make('reset'),
                Button::make('reload'),
            ]);
    }

    public function getColumns(): array
    {
        return [
            Column::make('name')->title('LCDA'),
            Column::make('city.name')->title('City'),
            Column::make('city.state.name')->title('State'),
            Column::make('status'),
            Column::make('created_at')->title('Date Created'),
            Column::make('updated_at')->title('Last Updated'),
            Column::computed('action')
                ->exportable(false)
                ->printable(false)
                ->width(60)
                ->addClass('text-center'),
        ];
    }

    protected function filename(): string
    {
        return 'LCDAs_' . date('YmdHis');
    }
}
