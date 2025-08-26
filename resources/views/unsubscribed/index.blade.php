@extends('layouts.afterlogin')

@section('content')
<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Manage Unsubscribed</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active">Manage Unsubscribed</li>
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

                                <form action="/unsubscribed" method="GET">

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
                                        <a href="/unsubscribed" class="btn btn-secondary">Reset Filters</a>
                                        &nbsp;&nbsp;

                                        <a href="{{ route('unsubscribed.export', request()->query()) }}"
                                            class="btn btn-success">Download CSV</a>
                                    </div>
                                </form>
                            </div>

                            <table class="table table-bordered table-hover">
                                <thead>
                                    <tr>
                                        <th>Email</th>
                                        <th>Created Time</th>
                                        <th>Not in Unsubscribed</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($unsubscribeds as $unsubscribed)
                                        <tr>
                                            <td>{{ $unsubscribed->email }}</td>
                                            <td>{{ $unsubscribed->created_time }}</td>
                                            <td>{{ $unsubscribed->not_in_unsubscribed == 1 ? 'Yes' : 'No' }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            <div class="d-flex justify-content-center mt-4">
                                {{ $unsubscribeds->links('vendor.pagination.bootstrap-5') }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
