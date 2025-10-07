@extends('admin.layout.app')

@section('content')
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6">
                    <h3 class="mb-0">{{ $title }}</h3>
                </div>
                <div class="col-sm-6">
                    <div></div>
                </div>
            </div>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    @include('admin.layout._messages')
                </div>
                <div class="col-md-12">
                    <div class="card mb-4">
                        <div class="card-header">
                            <h3 class="card-title">{{ $title }}</h3>
                        </div>
                        <div class="card-body p-0">
                            <table class="table table-striped" id="orders-table">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Customer Name</th>
                                        <th>Mobile</th>
                                        <th>Email</th>
                                        <th>Shipping Amount</th>
                                        <th>Discount</th>
                                        <th>Total</th>
                                        <th>Status</th>
                                        <th>Payment</th>
                                        <th>Date</th>
                                        <th>Action</th>
                                    </tr>
                                    <tr class="filters">
                                        <th></th> <!-- # -->
                                        <th></th> <!-- Customer Name -->
                                        <th></th> <!-- Mobile -->
                                        <th></th> <!-- Email -->
                                        <th></th> <!-- Shipping Amount -->
                                        <th></th> <!-- Discount -->
                                        <th></th> <!-- Total -->
                                        <th></th> <!-- Status -->
                                        <th></th> <!-- Payment -->
                                        <th></th> <!-- Date -->
                                        <th></th> <!-- Action -->
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="statusModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <form id="statusForm">
            <div class="modal-content">
                <div class="modal-header">
                <h5 class="modal-title">Update Order Status</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="modalOrderId" name="order_id">
                    <div class="mb-3">
                        <label for="modalStatus" class="form-label">Select Status</label>
                        <select id="modalStatus" name="status" class="form-select">
                        <option value="pending">Pending</option>
                        <option value="inprogress">In Progress</option>
                        <option value="completed">Completed</option>
                        <option value="delivered">Delivered</option>
                        <option value="canceled">Canceled</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                <button type="submit" class="btn btn-primary">Update Status</button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                </div>
            </div>
            </form>
        </div>
    </div>


@endsection

@push('script')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.5/css/dataTables.bootstrap5.min.css">
<script src="https://cdn.datatables.net/1.13.5/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.5/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
$(document).ready(function() {

    // $('#orders-table thead tr').clone(true).addClass('filters').appendTo('#orders-table thead');

    var table = $('#orders-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: '{{ route("orders.index") }}',
        orderCellsTop: true,
        fixedHeader: true,
        order: [[0, 'desc']],
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex' },
            { data: 'name', name: 'name' },
            { data: 'phone', name: 'phone' },
            { data: 'email', name: 'email' },
            { data: 'shipping_amount', name: 'shipping_amount' },
            { data: 'discount', name: 'discount' },
            { data: 'total', name: 'total' },
            { data: 'status', name: 'status' },
            { data: 'is_paid', name: 'is_paid', render: function(data){
                return data ? '<i class="bi bi-check-circle-fill text-success" title="Paid"></i>'
                            : '<i class="bi bi-x-circle-fill text-danger" title="Not Paid"></i>';
            }},
            { data: 'order_date', name: 'order_date' },
            { data: 'action', name: 'action', orderable: false, searchable: false },
        ],
        initComplete: function () {
            var api = this.api();

            api.columns().every(function (colIndex) {
                var column = this;

                if(colIndex === 0 || colIndex === 10) return;

                var select = $('<select class="form-select form-select-sm"><option value="">All</option></select>')
                    .appendTo($(column.header()).closest('thead').find('tr.filters th').eq(colIndex))
                    .on('change', function () {
                        var val = $(this).val();

                        if(colIndex === 8){
                            val = val === 'Paid' ? '1' : val === 'Not Paid' ? '0' : '';
                        }

                        if(colIndex === 7){
                            val = val === 'Completed' ? 'completed' : val === 'Pending' ? 'pending' : '';
                        }

                        var currentOrder = table.order();
                        column.search(val ? '^'+val+'$' : '', true, false).draw();
                        table.order(currentOrder).draw(false);
                    });

                column.data().unique().sort().each(function(d, j){
                    var text = d;
                    if(colIndex === 8){
                        text = d == 1 ? 'Paid' : 'Not Paid';
                    }
                    if(colIndex === 7){
                        text = d === 'completed' ? 'completed' : 'pending';
                    }
                    select.append('<option value="'+text+'">'+text+'</option>');
                });
            });
        }
    });

    // Handle Delete
    $('#orders-table').on('click', '.delete-btn', function () {
        let orderId = $(this).data('id');
        if (confirm('Are you sure you want to delete this order?')) {
            $.ajax({
                url: '{{ url("admin/orders") }}/' + orderId,
                type: 'DELETE',
                data: { _token: '{{ csrf_token() }}' },
                success: function(response) {
                    table.ajax.reload();
                    alert('Order deleted successfully.');
                },
                error: function() {
                    alert('Failed to delete order.');
                }
            });
        }
    });

    // Modal
    $(document).on('click', '.open-status-modal', function() {
        var btn = $(this);
        var orderId = btn.data('id');
        var currentStatus = btn.data('status');

        $('#modalOrderId').val(orderId);
        $('#modalStatus').val(currentStatus);
        $('#modalNote').val('');
        var modal = new bootstrap.Modal(document.getElementById('statusModal'));
        modal.show();
    });

    // Update Status
    $('#statusForm').on('submit', function(e){
        e.preventDefault();
        var orderId = $('#modalOrderId').val();
        var status = $('#modalStatus').val();
        var note = $('#modalNote').val();

        $.ajax({
            url: '{{ url("admin/orders") }}/' + orderId,
            type: 'POST',
            data: {
                status: status,
                _method: 'PUT',
                _token: '{{ csrf_token() }}'
            },
            success: function(res){
                if(res.success){
                    Swal.fire({ icon: 'success', title: 'Updated', text: 'Order status updated successfully', timer: 1500, showConfirmButton: false });
                    $('#statusModal').modal('hide');

                    var row = $('button.open-status-modal[data-id="'+orderId+'"]').closest('tr');
                    var statusCell = row.find('td').eq(7);
                    var iconClass = '';
                    switch(status){
                        case 'completed': iconClass = '<i class="bi bi-check-circle-fill text-success" title="Completed"></i>'; break;
                        case 'pending': iconClass = '<i class="bi bi-x-circle-fill text-warning" title="Pending"></i>'; break;
                        case 'inprogress': iconClass = '<i class="bi bi-hourglass-split text-info" title="In Progress"></i>'; break;
                        case 'delivered': iconClass = '<i class="bi bi-truck text-primary" title="Delivered"></i>'; break;
                        case 'canceled': iconClass = '<i class="bi bi-x-circle-fill text-danger" title="Canceled"></i>'; break;
                    }
                    statusCell.html(iconClass);
                }
            },
            error: function(){
                Swal.fire({ icon: 'error', title: 'Error', text: 'Failed to update status' });
            }
        });
    });

});

</script>
@endpush
