@extends('layouts.afterlogin')

@section('content')
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Reminder Logs</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active">Reminder Logs</li>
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

                        <div class="card-body table-responsive1">
                            <table id="example2" class="table table-bordered table-hover">
                                <thead>
                                    <tr>
                                        <th>Registration ID</th>
                                        <th>Registration Name</th>
                                        <th>Registration Email</th>
                                        <th>Reminder Sent At</th>
                                        <th>Days Before/After</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($reminderLogs as $log)
                                    <tr>
                                        <td>{{ $log->registernumber }}</td>
                                        <td>{{ $log->title }} {{ $log->first_name }} {{ $log->last_name }}</td>
                                        <td>{{ $log->email }}</td>
                                        <td>{{ $log->reminder_sent_at }}</td>
                                        <td>{{ $log->days_before_or_after }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                          
                            <!-- Pagination Controls -->
                          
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