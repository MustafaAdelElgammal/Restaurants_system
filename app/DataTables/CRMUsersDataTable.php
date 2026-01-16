<?php

namespace App\DataTables;

use App\Models\User;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Html\Editor\Editor;
use Yajra\DataTables\Html\Editor\Fields;
use Yajra\DataTables\Services\DataTable;

class CRMUsersDataTable extends DataTable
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
            ->editColumn('status', function($data){
				return ($data->status == 1)?trans('admin.active'):trans('admin.inactive');
			})
			->editColumn('operation', function($data){
			    $html = '<a href="'.route('CustomerProfile', $data->id).'" class="btn btn-primary"><i class="fa fa-eye"></i></a>';
			    
				return $html;
			})
			->editColumn('created_at', function($data){
				return date_format(date_create($data->created_at),'Y-m-d H:i:s');
			})
			->editColumn('segment_data', function($data){
			    if($data->orders_count != null && $data->orders_count != ''){
			        return ($data->orders_count.' '.trans('admin.orders'));
			    }
			    
			    if($data->total_orders_amount != null && $data->total_orders_amount != ''){
			        return ($data->total_orders_amount .' '.trans('home.EGP'));
			    }
			    
			    if($data->last_order_date != null && $data->last_order_date != ''){
			        return ($data->last_order_date);
			    }
				return '';
			})
			->rawColumns(['operation'])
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
        $quary = $this->request()->only('segmentation_id');
        
        if(isset($quary['segmentation_id']) && $quary['segmentation_id'] != '' && $quary['segmentation_id'] != null){
            $model = User::applySegmentation($quary['segmentation_id']);
        }
        //dd($model->toSql());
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
                    ->orderBy([0,'desc']);
    }

    /**
     * Get columns.
     *
     * @return array
     */
    protected function getColumns()
    {
        return [
            Column::make('id')->orderable(true)->searchable(true)->title('#'),
            Column::make('name')->name('name')->orderable(false)->searchable(false)->title(__('admin.name')),
            Column::make('email')->name('email')->orderable(false)->searchable(true)->title(__('admin.email')),
            Column::make('mobile')->name('mobile')->orderable(false)->searchable(true)->title(__('admin.mobile')),
            Column::make('status')->orderable(false)->searchable(false)->title(__('admin.status')),
            Column::make('balance')->orderable(true)->searchable(false)->title(__('admin.balance').' ('.__('home.EGP').')'),
            Column::make('created_at')->orderable(true)->searchable(true)->title(__('admin.created_at')),
            Column::make('segment_data')->orderable(true)->searchable(true)->title(__('admin.segment_data')),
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
