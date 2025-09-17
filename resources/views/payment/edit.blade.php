<div class="modal-dialog">
    <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title">Edit User</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <form id="editPaymentForm">
            <div class="modal-body">
                <div class="mb-3">
                    <label>Payment Type</label>
                    <select name="payment_type" class="form-control" required>
                        <option value="" selected disabled>Select Payment Type</option>
                        <option value="khalti" {{ $payment->payment_type == 'khalti' ? 'selected' : '' }}>Khalti</option>
                        <option value="esewa" {{ $payment->payment_type == 'esewa' ? 'selected' : '' }}>Esewa</option>
                        <option value="bank" {{ $payment->payment_type == 'bank' ? 'selected' : '' }}>Bank</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label>User Name</label>
                    <select name="user_id" class="form-control" required>
                        <option value="" selected disabled>Select User Name</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}" {{ $payment->user_id == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                        @endforeach
                    </select>
                </div>
                    <div class="mb-3">
                        <label>Amount</label>
                        <input type="number" name="amount" value="{{ $payment->amount }}" step="0.01" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Payment Date</label>
                        <input type="date" name="payment_date" value="{{ $payment->payment_date }}" class="form-control" required>
                    </div>
                    
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary">Update</button>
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

$('#editPaymentForm').submit(function(e){
    e.preventDefault();
    $.ajax({
        url: '/payments/{{ $payment->id }}',
        method: 'PUT',
        data: $(this).serialize(),
        success: function(res){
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
});
</script>
