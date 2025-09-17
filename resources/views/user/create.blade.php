<div class="modal-dialog">
    <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title">Create User</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <form id="createUserForm">
            <div class="modal-body">
                <div class="mb-3">
                    <label>Name</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary">Create</button>
            </div>
        </form>
    </div>
</div>

<script>
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    $('#createUserForm').submit(function(e) {
        e.preventDefault();

        $.ajax({
            url: '{{ route('users.store') }}',
            method: 'POST',
            data: $(this).serialize(),
            success: function(res) {
                $('#userModal').modal('hide'); // hide modal

                // SweetAlert success
                Swal.fire({
                    icon: 'success',
                    title: 'Success',
                    text: res.success,
                    timer: 2000,
                    showConfirmButton: false
                }).then(() => {
                    location.reload(); // reload AFTER SweetAlert closes
                });
            },
            error: function(err) {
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

    });
</script>
