@extends('layouts.afterlogin')

@section('content')
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Manage Session</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active">Manage Session</li>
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
                            <a href="{{ route('themes.create') }}" class="btn btn-primary mr-2">Create New Session</a>
                        </div>
                        <!-- /.card-header -->

                        <div class="card-body">
                            <div class="form-group mr-3">
                                <h4>Filter:</h4>
                            </div>
                            <form action="{{ route('themes.index') }}" method="GET">
                                <div class="d-flex justify-content-center mb-3">
                                    <!-- Topic Congress Filter -->
                                    <div class="form-group mr-3">
                                        <label for="topic_congress_id">Topic Congress:</label>
                                        <select name="topic_congress_id" id="topic_congress_id" class="form-control">
                                            <option value="">All Topics</option>
                                            @foreach($topics as $topic)
                                                <option value="{{ $topic->id }}" {{ request('topic_congress_id') == $topic->id ? 'selected' : '' }}>
                                                    {{ $topic->title }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <!-- Status Filter -->
                                    <!-- <div class="form-group mr-3">
                                        <label for="status">Status:</label>
                                        <select name="status" id="status" class="form-control">
                                            <option value="">All Statuses</option>
                                            <option value="Active" {{ request('status') == 'Active' ? 'selected' : '' }}>Active</option>
                                            <option value="Inactive" {{ request('status') == 'Inactive' ? 'selected' : '' }}>Inactive</option>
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
                                        <th>Title</th>
                                        <th>Topic</th>
                                        <th>Status</th>
                                        <th>Created Date</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($themes as $theme)
                                    <tr>
                                        <td>{{ $theme->title }}</td>
                                        <td>{{ $theme->topicCongress->title }}</td>
                                        <td>{{ $theme->status == '1' ? 'Active' : 'Inactive' }}</td>
                                        <td>{{ $theme->created_at }}</td>
                                        <td>
                                            <a href="{{ route('themes.edit', $theme->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                            <!-- <form action="{{ route('themes.destroy', $theme->id) }}" method="POST" style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                            </form> -->
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            <!-- Pagination Controls -->
                            <div class="d-flex justify-content-center mt-4">
                                {{ $themes->links('vendor.pagination.bootstrap-5') }}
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
