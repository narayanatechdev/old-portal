@extends('layouts.afterlogin')

@section('content')
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Congress Registrations</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active">Congress Registrations</li>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>
<!-- Alerts Container -->
    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                              <div id="alert-container"></div>
                            @if(session('error'))
                            <div class="alert alert-danger">{{ session('error') }}</div>
                            @endif

                            @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul>
                                    @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                            @endif


                            @if(session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
                            @endif
                        </div>
                        <!-- /.card-header -->
                        <!-- Filter Form -->
                        <div class="card-body">
                            <div class="form-group mr-3">
                                <h4>Filter:</h4>
                            </div>
                            <form action="{{ route('registrations.index') }}" method="GET">
                                <div class="d-flex justify-content-center mb-3">
                                    <!-- Event Filter -->
                                    <div class="form-group mr-3">
                                        <label for="event_id">Event:</label>
                                        <select name="event_id" id="event_id" class="form-control">
                                            <option value="">All Events</option>
                                            @foreach($events as $event)
                                            <option value="{{ $event->id }}"
                                                {{ request('event_id') == $event->id ? 'selected' : '' }}>
                                                {{ $event->name }}
                                            </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <!-- Status Filter -->
                                    <div class="form-group mr-3">
                                        <label for="status_id">Status:</label>
                                        <select name="status" id="status" class="form-control">
                                            <option value="">All Statuses</option>
                                            <option value="0">Payment Not Received</option>
                                            <option value="1">Payment Received</option>
                                            <option value="2">Cancelled</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group mr-3">
                                        <label for="registernumber">Register Number:</label>
                                        <input type="text" class="form-control" name="registernumber" value="{{ request('registernumber') }}" id="registernumber" placeholder="Enter Register Number">
                                    </div>
                                <div class="d-flex align-items-center mt-2">
                                    <button type="submit" class="btn btn-primary mr-2">Filter</button>
                                    <a href="{{ route('registrations.index') }}" class="btn btn-secondary">Reset Filters</a>
                                    &nbsp;&nbsp;
                                    <a href="{{ route('registrations.export', request()->query()) }}"
                                    class="btn btn-success">Download CSV</a>
                                </div>

                               
                            </form>
                        </div>

                        <div class="card-body table-responsive1">
                            <table id="example2" class="table table-bordered table-hover">
                                <thead>
                                    <tr>
                                      
                                        <th>Event Name</th>
                                        <th>ID</th>
                                        <th>User Name</th>
                                        <th>Registration Date</th>
                                        <th>Registration Fee</th>
                                        <th>Send Invoice Date</th>
                                        <th>Payment Due Date</th>
                                        <th>Payment Status</th>
                                        <th>Payment Reminder Count</th>
                                        <th>Last Payment Reminder Date</th>
                                        <th>Last Payment Type</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($registrations as $abstract)
                                    <tr>
                                  
                                        <td>{{ $abstract->event->name }}</td>
                                        <td>{{ $abstract->registernumber }}</td>
                                        <td>{{ $abstract->user->title }} {{ $abstract->user->first_name }}
                                            {{ $abstract->user->last_name }} <br />
                                            ({{ $abstract->user->email }})
                                        </td>
                                        <td>{{ $abstract->created_at }}</td>
                                        <td>
                                            @if ($abstract->currency_type == 'USD')
                                                ${{ $abstract->total_price }}
                                            @elseif ($abstract->currency_type == 'EUR')
                                                €{{ $abstract->total_price }}
                                            @elseif ($abstract->currency_type == 'GBP')
                                                £{{ $abstract->total_price }}
                                            @else
                                                {{ $abstract->total_price }} {{ $abstract->currency_type }}  <!-- Default case for other currencies -->
                                            @endif
                                        </td>
                                        <td>{{ $abstract->sendinvoicedate }}</td>
                                        
                                        <td>
                                           
                                           {{ $abstract->duedate }}
                                            <br/>
                                            @if ($abstract->status == 0)
                                                <button class="btn btn-warning btn-sm" onclick="openDueDateModal({{ $abstract->id }}, '{{ $abstract->duedate }}')">
                                                    Update Due Date
                                                </button>
                                            @endif    
                                            </td>
                                        
                                            <td>
                                                @if ($abstract->status == 0)
                                                    <span class="badge badge-warning">Pending</span>
                                                @elseif ($abstract->status == 1)
                                                    <span class="badge badge-success">Confirmed</span>
                                                @elseif ($abstract->status == 2)
                                                    <span class="badge badge-danger">Cancelled</span>
                                                    @if(!empty($abstract->cancel_reason))
                                                        <i class="fas fa-info-circle text-muted" data-toggle="tooltip" title="Reason: {{ $abstract->cancel_reason }}"></i>
                                                    @endif
                                                @endif
                                                <br/>
                                                <button class="btn btn-info btn-sm mt-1" onclick="showPaymentModal({{ $abstract->id }})">
                                                    Update Status
                                                </button>
                                            </td>
                                        <td>{{$abstract->reminder_count}}</td>
                                        <td>{{$abstract->reminder_date}}</td>
                                        <td>{{$abstract->reminder_type}}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            <!-- Pagination Controls -->
                            <div class="d-flex justify-content-center mt-4">
                           
                                {{ $registrations->appends(request()->except('page'))->links('vendor.pagination.bootstrap-5') }}
                            </div>
                        </div>
                        <!-- /.card-body -->
                    </div>
                    <!-- /.card -->
                </div>
            </div>
        </div>
    </section>
</div>

<!-- User Details Modal -->
<div class="modal fade" id="dueDateModal" tabindex="-1" role="dialog" aria-labelledby="dueDateModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="dueDateModalLabel">Update Due Date</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="due-date-alert-container"></div>
                <div class="form-group">
                    <label for="newDueDate">New Due Date:</label>
                    <input type="date" class="form-control" id="newDueDate" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" onclick="submitDueDateUpdate()">Submit</button>
            </div>
        </div>
    </div>
</div>

<!-- Payment Action Modal -->
<div class="modal fade" id="paymentActionModal" tabindex="-1" role="dialog" aria-labelledby="paymentActionModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="paymentActionModalLabel">Update Payment Status</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>Please select the new payment status:</p>
                <div class="btn-group-vertical w-100">
                    <button class="btn btn-warning mb-2" onclick="updatePaymentStatus('pending')">Mark as Pending</button>
                    <button class="btn btn-success mb-2" onclick="updatePaymentStatus('confirmed')">Mark as Confirmed</button>
                    <button class="btn btn-danger" onclick="askCancelReason()">Mark as Cancelled</button>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

    <!-- Cancel Reason Modal -->
<div class="modal fade" id="cancelReasonModal" tabindex="-1" role="dialog" aria-labelledby="cancelReasonModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="cancelReasonModalLabel">Provide Cancellation Reason</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <!-- Alert messages will be added here -->
                <div id="modal-alert-container"></div>
                <div class="form-group">
                    <label for="cancelReasonInput">Reason:</label>
                    <textarea class="form-control" id="cancelReasonInput" rows="3"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" onclick="submitCancelReason()">Submit</button>
            </div>
        </div>
    </div>
</div>


<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Bootstrap 4 JS -->
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>
    <!-- FontAwesome for icons -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/js/all.min.js"></script>

    <script>
        let abstractId;  // To store the ID of the current abstract
        
        // Due Date Modal functionality
        let currentDueDateId;
        function openDueDateModal(id, currentDate) {
            currentDueDateId = id;
            $('#newDueDate').val(currentDate);
            $('#dueDateModal').modal('show');
        }
        
        function submitDueDateUpdate() {
            const newDate = $('#newDueDate').val();
            if(!newDate) {
                $('#due-date-alert-container').html(`
                    <div class="alert alert-warning alert-dismissible fade show" role="alert">
                        Please select a date.
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                `);
                return;
            }
            
            $.ajax({
                url: '{{ route("updateDueDate") }}',
                type: 'POST',
                data: {
                    id: currentDueDateId,
                    dueDate: newDate,
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    $('#dueDateModal').modal('hide');
                    showAlert('Due date updated successfully', 'success');
                    scrollToTop();
                    setTimeout(function() {
                        location.reload();
                    }, 3000);
                },
                error: function(xhr) {
                    $('#dueDateModal').modal('hide');
                    showAlert('Error updating due date', 'danger');
                    scrollToTop();
                    setTimeout(function() {
                        location.reload();
                    }, 3000);
                }
            });
        }
        
        // Payment Status functionality
        function showPaymentModal(id) {
            abstractId = id;  // Store the ID when the modal is triggered
            $('#paymentActionModal').modal('show');  // Show the modal
        }
    
        function updatePaymentStatus(status) {
            // Hide the modal
            $('#paymentActionModal').modal('hide');
            
            // Call updateStatus with the appropriate numeric status
            if (status === 'pending') {
                updateStatus(abstractId, 0);
            } else if (status === 'confirmed') {
                updateStatus(abstractId, 1);
            }
        }
    
        function askCancelReason() {
            $('#paymentActionModal').modal('hide');
            $('#cancelReasonModal').modal('show');
        }
    
        function submitCancelReason() {
            var reason = $('#cancelReasonInput').val().trim(); // Get and trim the input value
            if (reason.length === 0) {
                showModalAlert('Please provide a reason for cancellation.', 'warning');
            } else {
                // Hide the modal
                $('#cancelReasonModal').modal('hide');
                
                // Update status to "Cancelled" (2)
                updateStatus(abstractId, 2, reason);
            }
        }
    
        function showModalAlert(message, type) {
            $('#modal-alert-container').empty();
            // Create a new alert element
            const alertHtml = `
                <div class="alert alert-${type} alert-dismissible fade show" role="alert">
                    ${message}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            `;
            // Add the alert to the modal body
            $('#modal-alert-container').append(alertHtml);
        }
    
        function showAlert(message, type) {
            // Remove any existing alerts
            $('#alert-container').empty();
            
            // Create a new alert
            const alertHtml = `
                <div class="alert alert-${type} alert-dismissible fade show" role="alert">
                    ${message}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            `;
            $('#alert-container').append(alertHtml);
        }
    
        function updateStatus(id, newStatus, reason = null) {
            // Determine which status string to send based on the numeric value
            let statusString;
            if (newStatus === 1) {
                statusString = 'received';
            } else if (newStatus === 2) {
                statusString = 'canceled';
            } else {
                // For pending (0) or any other status, we need to update the backend to handle it
                // For now, we'll just use a generic string
                statusString = 'pending';
            }
    
            $.ajax({
                url: '{{ route('paymentStatus') }}',
                type: 'POST',
                data: {
                    id: id,
                    status: statusString,
                    reason: reason,
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    showAlert('Payment status updated successfully', 'success');
                    scrollToTop();
                    setTimeout(function() {
                        location.reload();
                    }, 3000);
                },
                error: function(xhr) {
                    showAlert('Error updating payment status', 'danger');
                    scrollToTop();
                    setTimeout(function() {
                        location.reload();
                    }, 3000);
                }
            });
        }
        
        function scrollToTop() {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
        
        $(document).ready(function() {
            // Scroll to top when the page is loaded
            window.scrollTo({ top: 0, behavior: 'smooth' });
            
            // Initialize tooltips if using Bootstrap 4+
            $('[data-toggle="tooltip"]').tooltip();
        });
    </script>

@endsection