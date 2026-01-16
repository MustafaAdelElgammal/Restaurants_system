@can('users_edit')
<a href="{{ route('users.edit', $user->id) }}" class="btn btn-primary"> <i class="fa fa-edit"></i></a>
@endcan
@can('users_delete')
<a href="javascript:void(0);" onclick='Delete("delete-branch-{{ $user->id }}")' class="btn btn-danger">
    <i class="fa fa-trash"></i>
</a>
@endcan
@can('users_delete')
<form action="{{ route('users.destroy', $user->id) }}" method="post" id="delete-branch-{{ $user->id }}" class="d-none">
    @csrf
    @method('DELETE')
</form>
@endcan