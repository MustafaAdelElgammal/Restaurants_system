
<td>
    @can('areas_edit')
    <a href="{{ route('areas.edit', $id) }}" class="btn btn-primary"> <i class="fa fa-edit"></i></a>
    @endcan
    
    @can('areas_delete')
    <a href="javascript:void(0);" onclick='Delete("delete-area-{{ $id }}")' class="btn btn-danger">
        <i class="fa fa-trash"></i>
    </a>
    @endcan
    
</td>

@can('areas_delete')
<form action="{{ route('areas.destroy', $id) }}" method="post" id="delete-area-{{ $id }}" class="d-none">
    @csrf
    @method('DELETE')
</form>
@endcan