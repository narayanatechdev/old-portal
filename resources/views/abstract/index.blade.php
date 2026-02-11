@extends('layouts.afterlogin')

@section('content')
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Abstract Submission</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active">Abstract Submission</li>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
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

                        <!-- Filter Section Heading with Toggle Icon -->
                        {{-- <div class="row mb-3 card-body">
                            <div class="col-md-12 d-flex justify-content-between">
                                <h3>Filter</h3>
                                <button type="button" id="filter-toggle" class="btn btn-sm btn-outline-secondary">
                                    <i id="filter-icon" class="fa fa-plus"></i> <!-- Initially show "+" icon -->
                                </button>
                            </div>
                        </div> --}}
                        
                        <div class="row mb-3 card-body">
                            <div class="col-md-12 d-flex justify-content-between align-items-center">
                                <!-- Left Side: Submit Abstract Button -->
                               <a href="{{ route('user.abstract.submission') }}" class="btn btn-primary">
                                    <i class="fa fa-plus"></i> Submit Abstract
                                </a>
                                <!-- Right Side: Filter Text + Toggle -->
                                <div class="d-flex align-items-center">
                                    <h5 class="mb-0 mr-2">Filter</h5>
                                    <button type="button" id="filter-toggle" class="btn btn-sm btn-outline-secondary">
                                        <i id="filter-icon" class="fa fa-plus"></i>
                                    </button>
                                </div>
                            </div>
                        </div>


                        <!-- Filter Form (Initially hidden) -->
                        <div id="filter-form" class="card-body" style="display: none;">
                            <form action="{{ route('abstracts.index') }}" method="GET">
                                <!-- First Row: Event, Topic, Present, Status -->
                                <div class="row mb-3">
                                    <!-- Event Filter -->
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="event_id">Event:</label>
                                            <select name="event_id" id="event_id" class="form-control">
                                                <option value="">All Events</option>
                                                @foreach($events as $event)
                                                <option value="{{ $event->id }}" 
                                                    {{ request('event_id') == $event->id ? 'selected' : '' }}>{{ $event->name }}
                                                </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <!-- Topic Filter -->
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="topic_id">Topic:</label>
                                            <select name="topic_id" id="topic_id" class="form-control">
                                                <option value="">All Topics</option>
                                                @foreach($topics as $topic)
                                                <option value="{{ $topic->id }}" 
                                                    {{ request('topic_id') == $topic->id ? 'selected' : '' }}>{{ $topic->title }}
                                                </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <!-- Present Filter -->
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="present_id">Present:</label>
                                            <select name="present_id" id="present_id" class="form-control">
                                                <option value="">All Present Modes</option>
                                                @foreach($presents as $present)
                                                <option value="{{ $present->id }}" 
                                                    {{ request('present_id') == $present->id ? 'selected' : '' }}>{{ $present->title }}
                                                </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <!-- Status Filter -->
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="status_id">Status:</label>
                                            <select name="status_id" id="status_id" class="form-control">
                                                <option value="">All Statuses</option>
                                                @foreach($statuses as $status)
                                                <option value="{{ $status->id }}" 
                                                    {{ request('status_id') == $status->id ? 'selected' : '' }}>{{ $status->name }}
                                                </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <!-- Second Row: Register Number, Email, First Name, Last Name -->
                                <div class="row mb-3">
                                    <!-- Register Number Filter -->
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="registernumber">Register Number:</label>
                                            <input type="text" class="form-control" name="registernumber" 
                                                value="{{ request('registernumber') }}" id="registernumber" 
                                                placeholder="Enter Register Number">
                                        </div>
                                    </div>

                                    <!-- Email Filter -->
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="email">Email:</label>
                                            <input type="text" class="form-control" name="email" 
                                                value="{{ request('email') }}" id="email" 
                                                placeholder="Enter Email">
                                        </div>
                                    </div>

                                    <!-- First Name Filter -->
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="first_name">First Name:</label>
                                            <input type="text" class="form-control" name="first_name" 
                                                value="{{ request('first_name') }}" id="first_name" 
                                                placeholder="Enter First Name">
                                        </div>
                                    </div>

                                    <!-- Last Name Filter -->
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="last_name">Last Name:</label>
                                            <input type="text" class="form-control" name="last_name" 
                                                value="{{ request('last_name') }}" id="last_name" 
                                                placeholder="Enter Last Name">
                                        </div>
                                    </div>
                                </div>

                                <!-- Filter and Reset Buttons -->
                                <div class="d-flex align-items-center mt-2">
                                    <button type="submit" class="btn btn-primary mr-2">Filter</button>
                                    <a href="{{ route('abstracts.index') }}" class="btn btn-secondary">Reset Filters</a>
                                    &nbsp;&nbsp;
                                    <a href="{{ route('abstracts.export', request()->query()) }}" class="btn btn-success">Download CSV</a>
                                </div>
                            </form>
                        </div>

                        <div class="card-body table-responsive1" style="overflow: auto;">
                            <table id="example2" class="table table-bordered table-hover">
                                <thead>
                                    <tr>
                                        <th>Action</th>
                                        <th>Event Name</th>
                                        <th>Congress Name</th>
                                        <th>ID</th>
                                        <th>Duplicate-ID</th>
                                        <th>User Name</th>
                                        <th>Title</th>
                                        <th>Present</th>
                                        <th>Topic</th>
                                        <th>Session</th>
                                        <th>Keywords</th>
                                        <th>Authors</th>
                                        <th>Status</th>
                                        <th>Status Date</th>
                                        <th>Sub Date</th>
                                        <th>Registration Date</th>
                                        <th>Registration Fee</th>
                                        <th>Payment Due Date</th>
                                        <th>Payment Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($abstracts as $abstract)
                                    <tr>
                                        <td>
                                            <div class="btn-group">
                                                <button type="button" class="btn btn-info">Action</button>
                                                <button type="button" class="btn btn-info dropdown-toggle dropdown-icon"
                                                    data-toggle="dropdown">
                                                    <span class="sr-only">Toggle Dropdown</span>
                                                </button>
                                                <div class="dropdown-menu" role="menu">
                                                    @if ($abstract->abstract_file)
                                                    <a class="dropdown-item"
                                                        href="{{ route('download.file', ['type' => 'abstract', 'id' => $abstract->id]) }}">Download
                                                        Graphical Abstract</a>
                                                    @else
                                                    <a class="dropdown-item disabled">No Graphical Abstract File</a>
                                                    @endif
                                                    <div class="dropdown-divider"></div>
                                                    @if ($abstract->biography_file)
                                                    <a class="dropdown-item"
                                                        href="{{ route('download.file', ['type' => 'biography', 'id' => $abstract->id]) }}">Download
                                                        Biography</a>
                                                    @else
                                                    <a class="dropdown-item disabled">No Biography File</a>
                                                    @endif
                                                    <div class="dropdown-divider"></div>

                                                    @if ($abstract->abstract_file)
                                                    <a href="{{ route('invitation.generate', ['id' => $abstract->id]) }}"
                                                    class="dropdown-item">Generate Invitation Letter</a>
                                                    @else
                                                    <a class="dropdown-item disabled">No Generate Invitation Letter</a>
                                                    @endif
                                                    <div class="dropdown-divider"></div>
                                                    <a class="dropdown-item" 
                                                        href="{{ route('abstracts.exportfile', ['id' => $abstract->id]) }}">
                                                       Download Abstract File
                                                    </a>
                                                    <div class="dropdown-divider"></div>
                                                     <a class="dropdown-item" href="{{ route('abstract.edit', $abstract->id) }}">Edit Submission
                                                     </a>
                                                    
                                                   

                                                    <div class="dropdown-divider"></div>
                                                    @if ($abstract->abstract_file)
                                                    <a href="{{ route('setstatus', ['id' => $abstract->id]) }}"
                                                        class="dropdown-item">Set Status</a>
                                                    @else
                                                    <a class="dropdown-item disabled">No Set Status</a>
                                                    @endif

                                                    <div class="dropdown-divider"></div>   
                                                
                                                    <a href="{{ route('registration', ['id' => $abstract->id]) }}" class="dropdown-item">Congress Registration</a>
                                                    <div class="dropdown-divider"></div>
                                                    <a href="{{ route('registration.invoice',  [$abstract->id, 'methodcall' => 'admin']) }}" class="dropdown-item">Generate Invoice</a>
                                                    
                                                    <div class="dropdown-divider"></div>

                                                    <a href="{{ route('sendinvoice', ['id' => $abstract->id]) }}"
                                                        class="dropdown-item">Send Invoice</a>
                                                    <div class="dropdown-divider"></div> 

                                                    <div class="dropdown-divider"></div>
                                                    <a href="{{ route('registration.receipt', ['id' => $abstract->id]) }}" class="dropdown-item">Generate Receipt</a>
                                                    
                                                    <div class="dropdown-divider"></div>

                                                    <a href="{{ route('sendreceipt', ['id' => $abstract->id]) }}"
                                                    class="dropdown-item">Send Receipt</a>

                                                    <div class="dropdown-divider"></div>


                                                </div>
                                            </div>
                                        </td>

                                        <td>{{ $abstract->event->parent->name ?? 'Parent event not found' }}</td>
                                        <td>{{ $abstract->event->name }}</td>
                                        <td>{{ $abstract->registernumber }}</td>
                                        <td>{{ $abstract->pregisternumber }}</td>
                                        <td>
                                            <a href="#" class="user-details" 
                                               data-id="{{ $abstract->user->id }}">{{ $abstract->user->title }} 
                                               {{ $abstract->user->first_name }} {{ $abstract->user->last_name }}
                                            </a>
                                            <br />
                                            ({{ $abstract->user->email }})
                                            <a href="{{ route('users.edit', $abstract->user->id) }}" class="ml-2" target="_blank">
                                                <i class="fa fa-edit"></i> Edit
                                            </a>
                                        </td>
                                        <td>{{ html_entity_decode(strip_tags($abstract->abstract_title)) }}</td>
                                        <td>{{ optional($abstract->mode)->title ?? 'No Mode' }}</td>
                                        <td>{{ optional($abstract->topicCongress)->title ?? 'No Topic' }}</td>
                                        <td>{{ optional($abstract->theme)->title ?? 'No Theme' }}</td>
                                       
                                        <td>
                                        @php
                                            $keywords = json_decode($abstract->keywords, true);
                                        @endphp
                                        @if(isset($keywords['keywords']) && is_array($keywords['keywords']))
                                            @foreach($keywords['keywords'] as $keyword)
                                                <span class="badge bg-primary me-1">{{ $keyword }}</span>
                                            @endforeach
                                        @else
                                            —
                                        @endif
                                        </td>
                                       @php
                                            $authorsData = json_decode($abstract->authors, true);
                                        @endphp

                                        <td>
                                            @if(isset($authorsData['authors']) && is_array($authorsData['authors']))
                                            <a href="#" class="text-decoration-none text-primary d-inline-flex align-items-center"
                                                data-bs-toggle="modal" data-bs-target="#authorModal{{ $abstract->id }}">
                                                    <i class="bi bi-person-lines-fill me-1"></i> View Author{{ count($authorsData['authors']) > 1 ? 's' : '' }}
                                            </a>
                                                <!-- <a href="#" data-bs-toggle="modal" data-bs-target="#authorModal{{ $abstract->id }}">
                                                    View Author{{ count($authorsData['authors']) > 1 ? 's' : '' }}
                                                </a> -->

                                                <!-- Modal -->
                                                <div class="modal fade" id="authorModal{{ $abstract->id }}" tabindex="-1" aria-labelledby="authorModalLabel{{ $abstract->id }}" aria-hidden="true">
                                                    <div class="modal-dialog modal-lg modal-dialog-scrollable">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title" id="authorModalLabel{{ $abstract->id }}">Author Details</h5>
                                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                            </div>
                                                            <div class="modal-body">
                                                                @foreach($authorsData['authors'] as $index => $author)
                                                                    <div class="mb-4 p-3 border rounded shadow-sm bg-light">
                                                                        <h6 class="mb-1">Author {{ $index + 1 }} @if(!empty($author['presenting']))<span class="badge bg-success">Presenting</span>@endif</h6>
                                                                        <p class="mb-0"><strong>Name:</strong> {{ $author['first_name'] ?? '' }} {{ $author['last_name'] ?? '' }}</p>
                                                                        <p class="mb-0"><strong>Email:</strong> {{ $author['email'] ?? 'N/A' }}</p>
                                                                        <p class="mb-0"><strong>Affiliation:</strong> {{ implode(', ', $author['affiliations'] ?? []) }}</p>
                                                                        <p class="mb-0"><strong>Biography:</strong></p>
                                                                        <div class="small text-muted">{{ $author['biography'] ?? 'No biography provided.' }}</div>
                                                                    </div>
                                                                @endforeach
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @else
                                                <span class="text-muted">No authors</span>
                                            @endif
                                        </td>
                                         <td>{{ optional($abstract->status)->name ?? 'No Status' }}</td>
                                        <td>{{ $abstract->statusdate }}</td>
                                        <td>{{ $abstract->created_at }}</td>
                                        <td>{{ $abstract->registrations->created_at }}</td>
                                        <td>
                                            @if ($abstract->registrations->currency_type == 'USD')
                                                ${{ $abstract->registrations->total_price }}
                                            @elseif ($abstract->registrations->currency_type == 'EUR')
                                                €{{ $abstract->registrations->total_price }}
                                            @elseif ($abstract->registrations->currency_type == 'GBP')
                                                £{{ $abstract->registrations->total_price }}
                                            @else
                                                {{ $abstract->registrations->total_price }} {{ $abstract->registrations->currency_type }}  <!-- Default case for other currencies -->
                                            @endif
                                        </td>
                                        <td>
                                           
                                           {{ $abstract->registrations->duedate }}
                                            <br/>
                                            @if ($abstract->registrations->status == 0)
                                                <button class="btn btn-warning btn-sm" onclick="openDueDateModal({{ $abstract->registrations->id }}, '{{ $abstract->registrations->duedate }}')">
                                                    Update Due Date
                                                </button>
                                            @endif    
                                            </td>
                                        
                                            <td>
                                                {{-- @if ($abstract->registrations->status == 0)
                                                    <span class="badge badge-warning">Pending</span>
                                                @elseif ($abstract->registrations->status == 1)
                                                    <span class="badge badge-success">Confirmed</span>
                                                @elseif ($abstract->registrations->status == 2)
                                                    <span class="badge badge-danger">Cancelled</span>
                                                    @if(!empty($abstract->registrations->cancel_reason))
                                                        <i class="fas fa-info-circle text-muted" data-toggle="tooltip" title="Reason: {{ $abstract->registrations->cancel_reason }}"></i>
                                                    @endif
                                                @endif
                                                <br/>
                                                <button class="btn btn-info btn-sm mt-1" onclick="showPaymentModal({{ $abstract->registrations->id }})">
                                                    Update Status
                                                </button> --}}
                                                {{-- STATUS DISPLAY --}}
                                                @if ($abstract->registrations->status == 0)

                                                    <span class="badge badge-warning">Pending</span>

                                                @elseif ($abstract->registrations->status == 1)

                                                    <span class="badge badge-success">Confirmed</span>

                                                @elseif ($abstract->registrations->status == 2)

                                                    <span class="badge badge-danger">Cancelled</span>

                                                    @if(!empty($abstract->registrations->cancel_reason))
                                                        <i class="fas fa-info-circle text-muted"
                                                        data-toggle="tooltip"
                                                        title="Reason: {{ $abstract->registrations->cancel_reason }}">
                                                        </i>
                                                    @endif

                                                @elseif ($abstract->registrations->status == 3)

                                                    <span class="badge badge-primary">Pending Verification</span>

                                                    <br/>

                                                    {{-- Download Bank Receipt --}}
                                                    {{-- @if(!empty($abstract->registrations->bank_receipt_path))
                                                        <a href="{{ route('registration.bankReceipt', $abstract->registrations->id) }}"
                                                        class="btn btn-secondary btn-sm mt-1"
                                                        target="_blank">
                                                            <i class="fa fa-download"></i> Download Bank Receipt
                                                        </a>
                                                    @endif --}}
                                                    @if(!empty($abstract->registrations->bank_receipt_path))
                                                        <a href="{{ route('registration.bankReceipt', $abstract->registrations->id) }}"
                                                        target="_blank"
                                                        class="btn btn-secondary btn-sm mt-1">
                                                            <i class="fa fa-eye"></i> View Bank Receipt
                                                        </a>
                                                    @endif

                                                @endif

                                                <br/>

                                                {{-- UPDATE STATUS BUTTON --}}
                                                <button class="btn btn-info btn-sm mt-1"
                                                        onclick="showPaymentModal({{ $abstract->registrations->id }})">
                                                    Update Status
                                                </button>
                                            </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            <!-- Pagination Controls -->
                            <div class="d-flex justify-content-center mt-4">
                                {{ $abstracts->appends(request()->except('page'))->links('vendor.pagination.bootstrap-5') }}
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
