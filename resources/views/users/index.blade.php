@extends('layouts.afterlogin')

@section('content')
<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>User Management</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active">User Management</li>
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

                        <div class="card-body">
                            <form action="{{ route('users.index') }}" method="GET">
                                <div class="d-flex justify-content-center mb-3">
                                    <div class="form-group mr-3">
                                        <label for="gender">Gender:</label>
                                        <select name="gender" id="gender" class="form-control">
                                            <option value="">All Genders</option>
                                            <option value="Male" {{ request('gender') == 'Male' ? 'selected' : '' }}>Male</option>
                                            <option value="Female" {{ request('gender') == 'Female' ? 'selected' : '' }}>Female</option>
                                        </select>
                                    </div>

                                    <div class="form-group mr-3">
                                        <label for="country_id">Country:</label>
                                        <select name="country_id" id="country_id" class="form-control">
                                            <option value="">All Countries</option>
                                            @foreach($countries as $country)
                                                <option value="{{ $country->id }}"
                                                    {{ request('country_id') == $country->id ? 'selected' : '' }}>
                                                    {{ $country->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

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
                                    <a href="{{ route('users.index') }}" class="btn btn-secondary">Reset Filters</a>
                                    &nbsp;&nbsp;
                                    <!-- <a href="{{ route('users.export', request()->query()) }}" class="btn btn-success">Download CSV</a> -->
                                    <a href="{{ route('users.export', request()->query()) }}" class="btn btn-success">Download CSV</a>

                                </div>
                            </form>
                        </div>

                        <div class="card-body table-responsive">
                            <table class="table table-bordered table-hover">
                                <thead>
                                    <tr>
                                        <th>Action</th>
                                        <th>ID</th>
                                        <th>Name</th>
                                        <th>Gender</th>
                                        <th>Date of Birth</th>
                                        <th>Phone</th>
                                        <th>Affiliation</th>
                                        <th>Country</th>
                                        <th>Created At</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($users as $user)
                                    <tr>
                                        <td>
                                            <a href="{{ route('users.edit', $user) }}" class="btn btn-info">Edit</a>
                                        </td>
                                        <td>{{ $user->id }}</td>
                                        <td>
                                            <a href="#" class="user-details" data-id="{{ $user->id }}">
                                                {{ $user->title }} {{ $user->first_name }} {{ $user->last_name }}<br/>
                                                {{ $user->email }}
                                            </a>
                                        </td>
                                        <td>{{ $user->gender }}</td>
                                        <td>{{ \Carbon\Carbon::parse($user->date_of_birth)->format('m/d/Y') }}</td>
                                        <td>{{ $user->country_code }} {{ $user->work_phone }}</td>
                                        <td>{{ $user->affiliation }}</td>
                                        <td>{{ optional($user->country)->name ?? 'N/A' }}</td>
                                        <td>{{ \Carbon\Carbon::parse($user->created_at)->format('m/d/Y') }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            <div class="d-flex justify-content-center mt-4">
                                {{ $users->links('vendor.pagination.bootstrap-5') }}
                            </div>
                            
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<!-- User Details Modal -->
<div class="modal fade" id="userDetailsModal" tabindex="-1" role="dialog" aria-labelledby="userDetailsModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="userDetailsModalLabel">User Details</h5>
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

@endsection

@section('scripts')
<script>
    $('.user-details').on('click', function() {
        var userId = $(this).data('id');

        $.ajax({
            url: '/users/' + userId, // Adjust the URL according to your routes
            method: 'GET',
            success: function(data) {
                $('#userName').text(data.title + ' ' + data.first_name + ' ' + data.last_name);
                $('#userEmail').text(data.email);
                $('#userAffiliation').text(data.affiliation);
                $('#userCountry').text(data.country ? data.country.name : 'N/A');
                $('#userPhone').text(data.country_code + ' ' + data.work_phone);
                $('#gender').text(data.gender);
                $('#date_of_birth').text(data.date_of_birth);
                $('#userDetailsModal').modal('show');
            }
        });
    });
</script>
@endsection
