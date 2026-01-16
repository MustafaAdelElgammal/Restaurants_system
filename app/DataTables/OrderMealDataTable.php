<?php

namespace App\DataTables;

use Modules\Restaurant\Entities\OrderMeal;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Html\Editor\Editor;
use Yajra\DataTables\Html\Editor\Fields;
use Yajra\DataTables\Services\DataTable;
use App;
use DB;

class OrderMealDataTable extends DataTable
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
            
			->editColumn('branch', function($data){
				return ((App::getLocale() == 'en')?$data->branch_title_en:$data->branch_title_ar);
			})
			
			->editColumn('meal', function($data){
				return ((App::getLocale() == 'en')?$data->meal_title_en:$data->meal_title_ar);
			})
			
			->editColumn('menu', function($data){
				return ((App::getLocale() == 'en')?$data->menu_title_en:$data->menu_title_ar);
			})
			
			//->rawColumns(['operation','user'])
			->setRowId('id');
            //->setRowClass('{{ ($order_status == 0)?$order_status:"" }}');
    }

    /**
     * Get query source of dataTable.
     *
     * @param \App\Models\OrderMeal $model
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function query(OrderMeal $model)
    {
        $quary = $this->request()->only('date_from','date_to','branch_id','menu_id');
        //dd($model);
        $model = $model->join('orders','orders.id','=','order_meals.order_id')
            ->join('branches','branches.id','=','orders.branch_id')
            ->join('meals','meals.id','=','order_meals.meal_id')
            ->join('menu_sections','menu_sections.id','=','meals.menu_section_id');
        
        if(isset($quary['date_from']) && $quary['date_from'] != '' && $quary['date_from'] != null &&
           isset($quary['date_to']) && $quary['date_to'] != '' && $quary['date_to'] != null){
               $date_to = date('Y-m-d',strtotime($quary['date_to'].' +1 days'));
               //dd($date_to);
               $model = $model->whereBetween('order_meals.created_at',[$quary['date_from'],$date_to]);
        }
        
        if(isset($quary['branch_id']) && $quary['branch_id'] != '' && $quary['branch_id'] != null){
            $model = $model->where('orders.branch_id',$quary['branch_id']);
        }
        
        if(isset($quary['menu_id']) && $quary['menu_id'] != '' && $quary['menu_id'] != null){
            $model = $model->where('meals.menu_section_id',$quary['menu_id']);
        }
        
        return $model->groupBy('orders.branch_id','meals.menu_section_id','order_meals.meal_id','branches.title_en','branches.title_ar','menu_sections.title_en','menu_sections.title_ar','meals.title_en','meals.title_ar')
            ->select('order_meals.meal_id','orders.branch_id','branches.title_en as branch_title_en','branches.title_ar as branch_title_ar',
                'meals.menu_section_id','menu_sections.title_en as menu_title_en','menu_sections.title_ar as menu_title_ar',
                'meals.title_en as meal_title_en','meals.title_ar as meal_title_ar',
                DB::raw('count(*) as total_ordered'),DB::raw('sum(order_meals.quantity) as total_quantity'),DB::raw('sum((order_meals.quantity * order_meals.price)) as total_price'))
            ->newQuery();
    }

    /**
     * Optional method if you want to use html builder.
     *
     * @return \Yajra\DataTables\Html\Builder
     */
    public function html()
    {
        return $this->builder()
                    ->setTableId('meals_report_table')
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
            
            Column::make('meal_id')->orderable(true)->searchable(true)->title('#'),
            Column::make('meal')->name('meal_title_en')->orderable(false)->searchable(false)->title(__('admin.meals')),
            Column::make('menu')->name('menu_title_en')->orderable(false)->searchable(false)->title(__('admin.menus')),
            Column::make('branch')->name('branch_title_en')->orderable(false)->searchable(false)->title(__('admin.branch')),
            
            Column::make('total_ordered')->orderable(true)->searchable(false)->title(__('admin.net_price')),
            Column::make('total_quantity')->orderable(true)->searchable(false)->title(__('admin.net_price')),
            Column::make('total_price')->orderable(true)->searchable(false)->title(__('admin.net_price')),
        ];
    }

    /**
     * Get filename for export.
     *
     * @return string
     */
    protected function filename()
    {
        return 'OrderMeal_' . date('YmdHis');
    }
}
