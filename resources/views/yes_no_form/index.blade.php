@extends('layouts.afterlogin')

@section('content')
<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Manage Yes No Form</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active">Manage Yes No Form</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid h-100 d-flex flex-column">
            <div class="row flex-grow-1">
                <div class="col-12">
                    <div class="card h-100">
                        <div class="card-body table-responsive h-100">
                            @if(session('error'))
                                <div class="alert alert-danger">{{ session('error') }}</div>
                            @endif
                            @if(session('success'))
                                <div class="alert alert-success">{{ session('success') }}</div>
                            @endif

                            <div class="card-body">

                                <form action="/yes-no-form" method="GET">
    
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
    
                                    <div class="d-flex align-items-center mt-2">
                                        <button type="submit" class="btn btn-primary mr-2">Filter</button>
                                        <a href="/yes-no-form" class="btn btn-secondary">Reset Filters</a>
                                        &nbsp;&nbsp;
    
                                        <a href="{{ route('yes-no-form.export', request()->query()) }}"
                                            class="btn btn-success">Download CSV</a>
                                    </div>
                                </form>
                            </div>

                            <table class="table table-bordered table-hover">
                                <thead>
                                    <tr>
                                        <th>Full Name</th>
                                        <th>Email</th>
                                        <th>Affiliation</th>
                                        <th>Country</th>
                                        <th>Title</th>
                                        <th>Response</th>
                                        <th>First Name</th>
                                        <th>Last Name</th>
                                        <th>Email Alternative</th>
                                        <th>Note</th>
                                        <th>Created At</th>
                                        <th>In Users</th>
                                        <th>In Abstract Submission</th>
                                        <th>Register Number</th>
                                        <th>In Paid Registration</th>
                                        <th>In Nomination</th>
                                        <th>In Membership</th>
                                        <th>In Unsubscribed</th>
                                        <th>Events Attended</th>
                                        <th>Subject</th>
                                        <th>Template Name</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($yes_no_forms as $yes_no_form)
                                        <tr>
                                            <td>{{ $yes_no_form->full_name ?? '' }}</td>
                                            <td>{{ $yes_no_form->email ?? '' }}</td>
                                            <td>{{ $yes_no_form->affiliation ?? '' }}</td>
                                            <td>{{ $yes_no_form->country ?? '' }}</td>
                                            <td>{{ $yes_no_form->title ?? '' }}</td>
                                            <td>{{ $yes_no_form->Response ?? '' }}</td>
                                            <td>{{ $yes_no_form->firstname ?? '' }}</td>
                                            <td>{{ $yes_no_form->lastname ?? '' }}</td>
                                            <td>{{ $yes_no_form->email_alternative ?? '' }}</td>
                                            <td>{{ $yes_no_form->note ?? '' }}</td>
                                            <td>{{ $yes_no_form->created_at ?? '' }}</td>
                                            <td>{{ $yes_no_form->in_users ?? '' }}</td>
                                            <td>{{ $yes_no_form->in_abstract_submission ?? '' }}</td>
                                            <td>{{ $yes_no_form->registernumber ?? '' }}</td>
                                            <td>{{ $yes_no_form->in_paid_registration ?? '' }}</td>
                                            <td>{{ $yes_no_form->in_nomination ?? '' }}</td>
                                            <td>{{ $yes_no_form->in_membership ?? '' }}</td>
                                            <td>{{ $yes_no_form->in_unsubscribed ?? '' }}</td>
                                            <td>{{ $yes_no_form->events_attended ?? '' }}</td>
                                            <td>{{  Str::limit($yes_no_form->subject ?? '', 50) }}</td>
                                            <td>{{ $yes_no_form->template_name ?? '' }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            <div class="d-flex justify-content-center mt-4">
                                {{ $yes_no_forms->links('vendor.pagination.bootstrap-5') }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
