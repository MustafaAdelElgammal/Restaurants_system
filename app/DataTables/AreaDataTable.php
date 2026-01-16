<?php

namespace App\DataTables;


use Modules\Restaurant\Entities\Branch;
use Modules\Admin\Entities\Area;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Html\Editor\Editor;
use Yajra\DataTables\Html\Editor\Fields;
use Yajra\DataTables\Services\DataTable;

class AreaDataTable extends DataTable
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
            ->addColumn('edit', 'admin::areas.buttons')
            ->addColumn('check', function($data){
				return '<input type="checkbox" name="checkbox" class="tableChecked" value="'.$data->id.'" />';
			})
			
			->editColumn('status', function($data){
				return ($data->status == 1)?trans('admin.active'):trans('admin.inactive');
			})
            -> rawColumns([
                'edit','delete','check'
            ]);
    }

    /**
     * Get query source of dataTable.
     *
     * @param \App\Models\Area $model
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function query(Area $model)
    {
        $quary = $this->request()->only('branch_id');

        
        if(isset($quary['branch_id']) && $quary['branch_id'] != '' && $quary['branch_id'] != null){
            $model = $model->where('branch_id',$quary['branch_id']);
        }
        return $model->newQuery()->with(['Branch']);

    }

    /**
     * Optional method if you want to use html builder.
     *
     * @return \Yajra\DataTables\Html\Builder
     */
    public function html()
    {
        return $this->builder()
            ->setTableId('areas-table')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->lengthMenu([[10, 25, 50, 100, 1000], [10, 25, 50, 100, 1000]])
            ->parameters([
                'dom' => 'Blfrtip',
                'lengthMenu' => [
                    [10, 25, 50, 100, 1000, -1],
                    ['10', '25', '50', '100', '1000', 'Show all']
                ],
                'buttons' => [
                    ['extend' => 'print', 'className' => 'btn btn-primary', 'text' => 'Print Page'],
                    ['extend' => 'csv', 'className' => 'btn btn-info', 'text' => '<i class="fa fa-file"></i> CSV'],
                    ['extend' => 'excel', 'className' => 'btn btn-success', 'text' => '<i class="fa fa-file"></i> excel'],
                    ['extend' => 'pdf', 'className' => 'btn btn-default', 'text' => '<i class="fa fa-refresh">PDF</i>'],
                ]
            ])
            ->orderBy(1, 'asc');
//            ->orderBy(1);

    }

    /**
     * Get columns.
     *
     * @return array
     */
    protected function getColumns()
    {
        
        return [
            [
                'name' => 'check',
                'data' => 'check',
                'title' => '<input type="checkbox" id="checkAll"/> <script>$("#checkAll").change(function () {$("input:checkbox").prop(\'checked\', $(this).prop("checked"));});</script>',
                'orderable' => false,
                'searchable' => false,
                'exportable' => false,
                'printable' => false,
            ],
            'id',
            'name_en',
            'name_ar',
            'branch'=>'branch.title_en',
            'status',
            [
                'name' => 'edit',
                'data' => 'edit',
                'title' => __('home.Actions'),
                'exportable' => false,
                'printable' => false,
                'orderable' => false,
                'searchable' => false
            ],
        ];
    }

    /**
     * Get filename for export.
     *
     * @return string
     */
    protected function filename()
    {
        return 'Areas_' . date('YmdHis');
    }
}
