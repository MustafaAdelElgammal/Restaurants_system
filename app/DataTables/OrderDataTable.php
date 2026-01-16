<?php

namespace App\DataTables;

use Modules\Restaurant\Entities\Order;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Html\Editor\Editor;
use Yajra\DataTables\Html\Editor\Fields;
use Yajra\DataTables\Services\DataTable;
use App;

class OrderDataTable extends DataTable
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
            ->editColumn('user_name', function($data){
				return ($data->getUser)?$data->getUser->name:'User Not Found';
			})
			->editColumn('delivery', function($data){
				return ($data->getDelivery)?$data->getDelivery->name:'delivery Not Found';
			})
			->editColumn('mobile', function($data){
				return ($data->getUser)?$data->getUser->mobile:'User Not Found';
			})
			->editColumn('branch', function($data){
				return ($data->getBranch)?((App::getLocale() == 'en')?$data->getBranch->title_en:$data->getBranch->title_ar):'Branch Not Found';
			})
			->editColumn('payment_method', function($data){
				return ($data->getPaymentMethod)?((App::getLocale() == 'en')?$data->getPaymentMethod->title_en:$data->getPaymentMethod->title_ar):'Round Not Found';
			})
			->editColumn('order_type', function($data){
				return ($data->order_type != null && $data->order_type != '')?trans('admin.'.$data->order_type):'';
			})
			->editColumn('order_status', function($data){
				return __('home.'.Order::$status[$data->status]);
			})
			->editColumn('operation', function($data){
			    $html = '<a href="'.route('admin.orders.show',$data->id).'" class="btn btn-info"> <i class="fa fa-eye"></i></a>';
				return $html;
			})
			->editColumn('created_at', function($data){
				return date_format(date_create($data->created_at),'Y-m-d H:i:s');
			})
			->rawColumns(['operation','user'])
			->setRowId('id')
            ->setRowClass('{{ ($order_status == "Pending")?"pending-order":"" }}');
    }

    /**
     * Get query source of dataTable.
     *
     * @param \App\Models\Order $model
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function query(Order $model)
    {
        $quary = $this->request()->only('date_from','date_to','branch_id','payment_method_id','status','coupon','user_mobile','delivery_id','order_type');
        if(isset($quary['date_from']) && $quary['date_from'] != '' && $quary['date_from'] != null &&
           isset($quary['date_to']) && $quary['date_to'] != '' && $quary['date_to'] != null){
               $date_to = date('Y-m-d',strtotime($quary['date_to'].' +1 days'));
               //dd($date_to);
               $model = $model->whereBetween('created_at',[$quary['date_from'],$date_to]);
        }
        
        if(isset($quary['branch_id']) && $quary['branch_id'] != '' && $quary['branch_id'] != null){
            $model = $model->where('branch_id',$quary['branch_id']);
        }
        
        if(isset($quary['payment_method_id']) && $quary['payment_method_id'] != '' && $quary['payment_method_id'] != null){
            $model = $model->where('payment_method_id',$quary['payment_method_id']);
        }
        
        if(isset($quary['status']) && $quary['status'] != '' && $quary['status'] != null){
            $model = $model->where('status',$quary['status']);
        }
        if(isset($quary['order_type']) && $quary['order_type'] != '' && $quary['order_type'] != null){
            $model = $model->where('order_type',$quary['order_type']);
        }
        
        if(isset($quary['coupon']) && $quary['coupon'] != '' && $quary['coupon'] != null){
            $model = $model->where('coupon',$quary['coupon']);
        }
        
        if(isset($quary['delivery_id']) && $quary['delivery_id'] != '' && $quary['delivery_id'] != null){
            $model = $model->where('delivery_id',$quary['delivery_id']);
        }
        
        return $model->with('getUser','getBranch','getPaymentMethod','getDelivery')->newQuery();
    }

    /**
     * Optional method if you want to use html builder.
     *
     * @return \Yajra\DataTables\Html\Builder
     */
    public function html()
    {
        return $this->builder()
                    ->setTableId('orders_table')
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
            Column::make('user_name')->name('getUser.name')->orderable(false)->searchable(false)->title(__('admin.user_name')),
            Column::make('mobile')->name('getUser.mobile')->orderable(false)->searchable(true)->title(__('admin.mobile')),
            Column::make('branch')->name('getBranch.title_en')->orderable(false)->searchable(false)->title(__('admin.branch')),
            Column::make('payment_method')->name('getPaymentMethod.title_en')->orderable(false)->searchable(false)->title(__('admin.payment_method')),
            Column::make('net_price')->orderable(true)->searchable(false)->title(__('admin.net_price')),
            
            Column::make('order_type')->orderable(false)->searchable(false)->title(__('admin.order_type')),
            Column::make('order_status')->orderable(false)->searchable(false)->title(__('admin.order_status')),
           // Column::make('delivery')->orderable(false)->searchable(false)->title(__('admin.delivery')),
            //Column::make('delivery_period')->orderable(false)->searchable(false)->title(__('admin.delivery_period')),
            Column::make('send_from')->orderable(false)->searchable(false)->title(__('admin.send_from')),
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
        return 'Order_' . date('YmdHis');
    }
}
