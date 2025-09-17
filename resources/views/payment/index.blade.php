@extends('layout.sidebar')

@section('title', 'Payment Management')
@section('payment_active', 'active')
@section('page_content')

<div class="d-flex justify-content-between mb-3">
    <h2>Payments</h2>
    <button class="btn btn-primary" id="createPaymentBtn">Create Payment</button>
</div>

<table class="table table-bordered" id="paymentsTable">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Payment Type</th>
            <th>UserName</th>
            <th>Amount</th>
            <th>Payment Date</th>
            <th>Next Renew Date</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        @foreach($payments as $payment)
        <tr id="payment-{{ $payment->id }}">
            <td>{{ $payment->id }}</td>
            <td>{{ $payment->payment_type }}</td>
            <td>{{ $payment->user->name }}</td>
            <td>{{ $payment->amount }}</td>
            <td>{{ $payment->payment_date }}</td>
            <td>{{ $payment->next_renew_date }}</td>
            <td>
                <button class="btn btn-sm btn-warning editPaymentBtn" data-id="{{ $payment->id }}">Edit</button>
                <button class="btn btn-sm btn-danger deletePaymentBtn" data-id="{{ $payment->id }}">Delete</button>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

<!-- Modal placeholder -->
<div class="modal fade" id="paymentModal" tabindex="-1" aria-hidden="true"></div>

@endsection

@section('scripts')
<script>
$(document).ready(function(){

    // Open Create Modal
    $('#createPaymentBtn').click(function(){
        $.get('{{ route("payments.create") }}', function(data){
            $('#paymentModal').html(data).modal('show');
        });
    });

    // Open Edit Modal
    $('.editPaymentBtn').click(function(){
        let id = $(this).data('id');
        $.get('/payments/'+id+'/edit', function(data){
            $('#paymentModal').html(data).modal('show');
        });
    });

    // Delete user
    $('.deletePaymentBtn').click(function(){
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
                url: '/payments/'+id,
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
