<?php

namespace App\DataTables;

use App\Models\MediSwift;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Html\Editor\Editor;
use Yajra\DataTables\Html\Editor\Fields;
use Yajra\DataTables\Services\DataTable;

class MediSwiftDataTable extends DataTable
{
    /**
     * Build the DataTable class.
     *
     * @param QueryBuilder $query Results from query() method.
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->addColumn('action', function($row){
                $viewUrl = route('mediswift.get', $row->id);
                $btn = '<div class="btn-group">';
                $btn .= '<a href="' . $viewUrl . '" class="btn bg-gradient-dark btn-sm" title="Edit"><i class="material-icons">edit</i></a>';
                $btn .= '&nbsp;';
                $btn .= '<button onclick="deleteVendor(' . $row->id . ')" class="btn bg-gradient-danger btn-sm" title="Delete"><i class="material-icons">delete</i></button>';
                $btn .= '</div>';
                return $btn;
            })
            ->editColumn('emergency_phone', function($row){
                $phone = str_pad($row->emergency_phone, 11, '0', STR_PAD_LEFT);
                return '<a href="tel:'.$phone.'">'. $phone. '</a>';
            })
            ->rawColumns(['action', 'emergency_phone'])
            ->setRowId('id');
    }

    /**
     * Get the query source of dataTable.
     */
    public function query(MediSwift $model): QueryBuilder
    {
        return $model->newQuery()->with(['state', 'city', 'lcda']);
    }

    /**
     * Optional method if you want to use the html builder.
     */
    public function html(): HtmlBuilder
    {
        return $this->builder()
                    ->setTableId('mediswift-table')
                    ->columns($this->getColumns())
                    ->minifiedAjax()
                    //->dom('Bfrtip')
                    ->orderBy(1)
                    ->selectStyleSingle()
                    ->buttons([
                        Button::make('excel'),
                        Button::make('csv'),
                        Button::make('pdf'),
                        Button::make('print'),
                        Button::make('reset'),
                        Button::make('reload')
                    ]);
    }

    /**
     * Get the dataTable columns definition.
     */
    public function getColumns(): array
    {
        return [
            Column::make('hospital_name'),
            Column::make('emergency_phone'),
            Column::make('state.name')->title('State'),
            Column::make('city.name')->title('LGA'),
            Column::make('lcda.name')->title('LCDA'),
            Column::make('team_name'),
            Column::make('created_at'),
            Column::computed('action')
                  ->exportable(false)
                  ->printable(false)
                  ->width(60)
                  ->addClass('text-center'),
        ];
    }

    /**
     * Get the filename for export.
     */
    protected function filename(): string
    {
        return 'MediSwift_' . date('YmdHis');
    }
}
