
<td>
    @can('regions_edit')
    <a href="{{ route('regions.edit', $id) }}" class="btn btn-primary"> <i class="fa fa-edit"></i></a>
    @endcan
    
    @can('regions_delete')
    <a href="javascript:void(0);" onclick='Delete("delete-area-{{ $id }}")' class="btn btn-danger">
        <i class="fa fa-trash"></i>
    </a>
    @endcan
    
</td>

@can('regions_delete')
<form action="{{ route('regions.destroy', $id) }}" method="post" id="delete-area-{{ $id }}" class="d-none">
    @csrf
    @method('DELETE')
</form>
@endcan