@extends('layouts.afterlogin')

@section('content')
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Manage Events</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active">Manage Events</li>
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
                           <a href="{{ route('events.create') }}" class="btn btn-primary mr-2">Create Event</a>
                          
                        </div>
                        <!-- /.card-header -->

                     
                        <div class="card-body table-responsive1">
                            @if(session('error'))
                            <div class="alert alert-danger">{{ session('error') }}</div>
                            @endif

                            @if(session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
                            @endif
                            <table id="example2" class="table table-bordered table-hover">
                                <thead>
                                    <tr>
                                        <th>Title Name</th>
                                        <th>Registration Start/Next Number</th>
                                        <th>Email</th>
                                        <th>Invitation</th>
                                        <th>Status</th>
                                        <th>Status Date</th>
                                        <th>Created Date</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($events as $abstract)
                                    <tr>
                                        <td>{{ $abstract->name }}
                                            <br />
                                            {{ $abstract->eventdate }}
                                            <br />
                                            {{ $abstract->url }}
                                        </td>
                                        <td>
                                            {{ $abstract->startNumber }}
                                            <br />
                                            {{ $abstract->nextNumber }}
                                        </td>

                                        <td>
                                            <img src="{{ url('storage/' . $abstract->emailbannerurl) }}"
                                                alt="Email Banner" style="width:100px; height: auto;">
                                               
                                            @if ($abstract->emailbannerurl)
                                            <a href="{{ asset('storage/' . $abstract->emailbannerurl) }}" download>
                                                <i class="fas fa-download"></i>
                                            </a>
                                            @else
                                            No Email Banner
                                            @endif

                                            <!-- <a href="{{ route('events.downloadEmailBanner', $abstract) }}"
                                                class="btn btn-primary mt-2">Download Email Banner</a> -->
                                        </td>
                                        <td>

                                            <img src="{{ url('storage/' . $abstract->invitationbanner) }}"
                                                alt="Invitation Banner" style="width: 100px; height: auto;">

                                            @if ($abstract->invitationbanner)
                                            <a href="{{ asset('storage/' . $abstract->invitationbanner) }}" download>
                                                <i class="fas fa-download"></i>
                                            </a>
                                            @else
                                            No Invitation Banner
                                            @endif

                                            <!-- <a href="{{ route('events.downloadInvitationBanner', $abstract) }}"
                                                class="btn btn-primary mt-2">Download Invitation Banner</a> -->

                                        </td>
                                        <td>{{ $abstract->status == 1 ? 'Active' : 'Inactive' }}</td>


                                        <td>{{ $abstract->statusdate }}</td>
                                        <td>{{ $abstract->created_at }}</td>
                                        <td><a href="{{ route('events.edit', $abstract->id) }}" class="btn btn-warning btn-sm">Edit</a></td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            <!-- Pagination Controls -->
                            <div class="d-flex justify-content-center mt-4">
                                {{ $events->links('vendor.pagination.bootstrap-5') }}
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
@endsection