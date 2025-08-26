@extends('layouts.afterlogin')

@section('content')
<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Nomination</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active">Nomination</li>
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
                        <!-- <div class="card-body">

                            <form action="{{ route('membership.index') }}" method="GET">

                                <div class="d-flex align-items-center mt-2">
                                    
                                    <a href="{{ route('membership.exportnomination', request()->query()) }}"
                                        class="btn btn-success">Download CSV</a>
                                </div>
                            </form>
                        </div> -->

                        <div class="card-body">
                            <form action="{{ route('membership.nomination') }}" method="GET">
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
                                   
                                    <a href="{{ route('membership.exportnomination', request()->query()) }}"
                                    class="btn btn-success">Download CSV</a>
                                </div>
                            </form>
                        </div>

                        <div class="card-body table-responsive">
                            <table class="table table-bordered table-hover">
                                <thead>
                                    <tr>
                                        <th>UserName</th>
                                        <th>Date of Birth</th>
                                        <th>Affiliation</th>
                                        <th>Country</th>
                                        <th>Category</th>
                                        <th>Registration Date</th>
                                        <th>Delete</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($memberships as $membership)
                                    <tr>
                                        <td>
                                            <a href="#" class="user-details" data-id="{{ $membership->id }}">
                                                {{ $membership->title }} {{ $membership->firstname }}
                                                {{ $membership->lastname }}
                                            </a>
                                            <br />
                                            ({{ $membership->email }})
                                        </td>
                                        <td>{{ $membership->date_of_birth }}</td>
                                        <td>{{ $membership->affiliation}}</td>
                                        <td>{{ $membership->country }}</td>
                                        <td>{{ $membership->category_of_nomination}} </td>
                                        <td>{{ $membership->created_time}}</td>
                                        <td>
                                            <form action="{{ route('membership.destroynomination', $membership->id) }}"
                                                method="POST" style="display:inline" onsubmit="return confirmDelete()">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                            </form>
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
<script>
    function confirmDelete() {
        return confirm('Are you sure you want to delete this nomination?');
    }
</script>
@endsection