@extends('layouts.afterlogin')

@section('content')
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Manage Topic Congress</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active">Manage Topic Congress</li>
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
                            <a href="{{ route('topic_congress.create') }}" class="btn btn-primary mr-2">Create New
                                Topic</a>

                        </div>
                        <!-- /.card-header -->

                        <div class="card-body">
                            <div class="form-group mr-3">
                                <h4>Filter:</h4>
                            </div>
                            <form action="{{ route('topic_congress.index') }}" method="GET">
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
                                    <!-- <div class="form-group mr-3">
                                        <label for="status">Status:</label>
                                        <select name="status" id="status" class="form-control">

                                        <option value="">All Status</option>
                                            <option value="1">Active
                                            </option>
                                            <option value="0">InActive
                                            </option>

                                        </select>
                                    </div> -->
                                </div>
                                <div class="d-flex align-items-center mt-2">
                                    <button type="submit" class="btn btn-primary mr-2">Filter</button>
                                   
                                </div>
                            </form>
                        </div>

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
                                    <th>Event</th>
                                        <th>Title</th>
                                        
                                        <th>Alias Name</th>
                                        <th>Sequence</th>
                                        <th>Status</th>
                                        <th>Created Date</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($topics as $topic)
                                    <tr>
                                        <td>{{ $topic->event->name }}</td>
                                        <td>{{ $topic->title }}</td>
                                        <td>{{ $topic->alias_name }}</td>
                                        <td>{{ $topic->sequence }}</td>
                                        <td>{{ $topic->status == 1 ? 'Active' : 'Inactive' }}</td>

                                        <td>{{ $topic->created_at }}</td>
                                        <td><a href="{{ route('topic_congress.edit', $topic->id) }}"
                                                class="btn btn-warning btn-sm">Edit</a></td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            <!-- Pagination Controls -->
                            <div class="d-flex justify-content-center mt-4">
                                {{ $topics->links('vendor.pagination.bootstrap-5') }}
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