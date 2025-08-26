@extends('layouts.afterlogin')

@section('content')
<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Membership</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active">Membership</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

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

                        <!-- Filter Form -->
                    
                        <div class="card-body">
                            <form action="{{ route('membership.index') }}" method="GET">
                                <div class="d-flex justify-content-center mb-3">

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="email">Email:</label>
                                            <input type="text" class="form-control" name="email" 
                                                value="{{ request('email') }}" id="email" 
                                                placeholder="Enter Email">
                                        </div>
                                    </div>
                                </div>

                                 <!-- Filter and Reset Buttons -->
                                 <div class="d-flex align-items-center mt-2">
                                    <button type="submit" class="btn btn-primary mr-2">Filter</button>
                                    <a href="{{ route('membership.index') }}" class="btn btn-secondary">Reset Filters</a>
                                    &nbsp;&nbsp;
                                   
                                    <a href="{{ route('membership.export', request()->query()) }}"
                                    class="btn btn-success">Download CSV</a>
                                </div>
                            </form>
                        </div>

                        

                       

                        <div class="card-body table-responsive">
                            <table class="table table-bordered table-hover">
                                <thead>
                                    <tr>
                                        <th>Action</th>
                                        <th>UserName</th>
                                        <th>Date of Birth</th>
                                        <th>Affiliation</th>
                                        <th>Country</th>
                                        <th>Category</th>
                                        <th>Registration Date</th>
                                        <th>Status</th>
                                        <th>Status Date</th>
                                        <th>Delete</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($memberships as $membership)
                                    <tr>
                                    <td>
                                            <div class="btn-group">
                                                <button type="button" class="btn btn-info">Action</button>
                                                <button type="button" class="btn btn-info dropdown-toggle dropdown-icon"
                                                    data-toggle="dropdown">
                                                    <span class="sr-only">Toggle Dropdown</span>
                                                </button>
                                                <div class="dropdown-menu" role="menu">
                                                    
                                                    <div class="dropdown-divider"></div>
                                                     <a href="{{ route('membership.setstatusmembership', ['id' => $membership->id]) }}"
                                                    class="dropdown-item">Set Status</a>

                                                    <div class="dropdown-divider"></div>
                                                     <a href="{{ route('membership.sendcertificate', ['id' => $membership->id]) }}"
                                                    class="dropdown-item">Send Certificate  </a>

                                                    <div class="dropdown-divider"></div>
                                                    <a href="{{ route('membership.invoice', ['id' => $membership->id]) }}"  class="dropdown-item">Download Invoice</a>

                                                    <div class="dropdown-divider"></div>
                                                    <a href="{{ route('membership.receipt', ['id' => $membership->id]) }}"  class="dropdown-item">Download Receipt</a>
                                                   
                                                    <div class="dropdown-divider"></div>
                                                     <a href="{{ route('membership.sendReceipt', ['id' => $membership->id]) }}"
                                                    class="dropdown-item">Send Receipt</a>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <a href="#" class="member-details" data-id="{{ $membership->id }}">
                                                {{ $membership->title }} {{ $membership->firstname }}
                                                {{ $membership->lastname }}
                                            </a>
                                            <br />
                                            ({{ $membership->email }})
                                        </td>
                                        <td>{{ $membership->date_of_birth }}</td>
                                        <td>{{ $membership->affiliation}}</td>
                                        <td>{{ $membership->country }}</td>
                                        <td>{{ $membership->category_of_membership}} </td>
                                        <td>{{ $membership->created_time}}</td>
                                        
                                        <td>{{ optional($membership->membershipstatus)->name ?? 'No Status' }}</td>
                                        <td>{{ $membership->statusdate }}</td>
                                        <td>
                                            <form action="{{ route('membership.destroy', $membership->id) }}"
                                                method="POST" style="display:inline" onsubmit="return confirmDelete()">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                            </form>
                                            <!-- View Details Button -->
                                            
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            <div class="d-flex justify-content-center mt-4">
                                {{ $memberships->links('vendor.pagination.bootstrap-5') }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
<!-- Modal -->
<!-- User Details Modal -->
<div class="modal fade" id="userDetailsModal" tabindex="-1" role="dialog" aria-labelledby="userDetailsModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="userDetailsModalLabel">Membership Details</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <p><strong>Name:</strong> <span id="userName"></span></p>
                    <p><strong>Email:</strong> <span id="userEmail"></span></p>
                    <p><strong>Affiliation:</strong> <span id="userAffiliation"></span></p>
                    <p><strong>Country:</strong> <span id="userCountry"></span></p>
                    <p><strong>Phone:</strong> <span id="userPhone"></span></p>
                    <p><strong>Gender:</strong> <span id="gender"></span></p>
                    <p><strong>Date of Birth:</strong> <span id="date_of_birth"></span></p>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    function confirmDelete() {
        return confirm('Are you sure you want to delete this membership?');
    }
</script>

@endsection
