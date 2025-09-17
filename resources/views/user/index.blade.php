@extends('layout.sidebar')

@section('title', 'User Management')
@section('users_active', 'active')
@section('page_content')

<div class="d-flex justify-content-between mb-3">
    <h2>Users</h2>
    <button class="btn btn-primary" id="createUserBtn">Create User</button>
</div>

<table class="table table-bordered" id="usersTable">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        @foreach($users as $user)
        <tr id="user-{{ $user->id }}">
            <td>{{ $user->id }}</td>
            <td>{{ $user->name }}</td>
            <td>{{ $user->email }}</td>
            <td>
                <button class="btn btn-sm btn-warning editUserBtn" data-id="{{ $user->id }}">Edit</button>
                <button class="btn btn-sm btn-danger deleteUserBtn" data-id="{{ $user->id }}">Delete</button>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

<!-- Modal placeholder -->
<div class="modal fade" id="userModal" tabindex="-1" aria-hidden="true"></div>

@endsection

@section('scripts')
<script>
$(document).ready(function(){

    // Open Create Modal
    $('#createUserBtn').click(function(){
        $.get('{{ route("users.create") }}', function(data){
            $('#userModal').html(data).modal('show');
        });
    });

    // Open Edit Modal
    $('.editUserBtn').click(function(){
        let id = $(this).data('id');
        $.get('/users/'+id+'/edit', function(data){
            $('#userModal').html(data).modal('show');
        });
    });

    // Delete user
    $('.deleteUserBtn').click(function(){
        Swal.fire({
            title: 'Are you sure?',
            text: 'You won\'t be able to revert this!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if(result.isConfirmed){
            let id = $(this).data('id');
            $.ajax({
                url: '/users/'+id,
                type: 'DELETE',
                data: {_token: '{{ csrf_token() }}'},
                success: function(res){
                    Swal.fire({
                        icon: 'success',
                        title: 'Success',
                        text: res.success,
                        timer: 2000,
                        showConfirmButton: false
                    }).then(() => {
                        location.reload(); // reload after alert closes
                    });

                },
                error: function(err){
                    let errorMsg = err.responseJSON?.error || 'Something went wrong!';

                    // SweetAlert error
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: errorMsg,
                        timer: 3000,
                        showConfirmButton: false
                    }).then(() => {
                        location.reload(); // reload after alert closes
                    });
                    }
                });
            }
        });
    });

});
</script>
@endsection
