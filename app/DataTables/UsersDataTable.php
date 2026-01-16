<?php

namespace App\DataTables;

use App\Models\User;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Html\Editor\Editor;
use Yajra\DataTables\Html\Editor\Fields;
use Yajra\DataTables\Services\DataTable;

class UsersDataTable extends DataTable
{
    /**
     * Build DataTable class.
     *
     * @param mixed $query Results from query() method.
     * @return \Yajra\DataTables\DataTableAbstract
     */
    public function dataTable($query)
    {
        return datatables()
            ->eloquent($query)
            ->addColumn('check', function($data){
				return ('<input type="checkbox" name="checkbox" class="tableChecked"  value="'.$data->id.'" />');
			})
            ->editColumn('status', function($data){
				return ($data->status == 1)?trans('admin.active'):trans('admin.inactive');
			})
			->editColumn('operation', function($data){
			    $user = $data;
			    $html = view('admin::users.operations',compact('user'))->render();
			    
				return $html;
			})
			->editColumn('created_at', function($data){
				return date_format(date_create($data->created_at),'Y-m-d H:i:s');
			})
			->rawColumns(['operation','check'])
			->setRowId('id');
    }

    /**
     * Get query source of dataTable.
     *
     * @param \App\Models\User $model
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function query(User $model)
    {
        return $model->newQuery();
    }

    /**
     * Optional method if you want to use html builder.
     *
     * @return \Yajra\DataTables\Html\Builder
     */
    public function html()
    {
        return $this->builder()
                    ->setTableId('users_table')
                    ->columns($this->getColumns())
                    ->minifiedAjax()
                    ->dom('<lf<t>ip>')
                    ->parameters([
                        //'responsive' => true,
                        'scrollX' => true,
                        'lengthMenu' => [[10, 25, 50, 100,200,500], [10, 25, 50, 100,200,500]],
                        'iDisplayLength' => 25,
                        'dom' => 'Blfrtip',
                        'buttons' => ['excel', 'print'],
                    ])
                    ->orderBy([1,'desc']);
    }

    /**
     * Get columns.
     *
     * @return array
     */
    protected function getColumns()
    {
        return [
            Column::make('check')->orderable(false)->searchable(false)->title(''),
            Column::make('id')->orderable(true)->searchable(true)->title('#'),
            Column::make('name')->name('name')->orderable(false)->searchable(false)->title(__('admin.name')),
            Column::make('email')->name('email')->orderable(false)->searchable(true)->title(__('admin.email')),
            Column::make('mobile')->name('mobile')->orderable(false)->searchable(true)->title(__('admin.mobile')),
            Column::make('status')->orderable(false)->searchable(false)->title(__('admin.created_at')),
            Column::make('created_at')->orderable(true)->searchable(true)->title(__('admin.created_at')),
            Column::make('operation')->orderable(false)->searchable(false)->title(__('admin.operations'))
            
        ];
    }

    /**
     * Get filename for export.
     *
     * @return string
     */
    protected function filename()
    {
        return 'Users_' . date('YmdHis');
    }
}
