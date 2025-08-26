@extends('layouts.afterlogin')

@section('content')
<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Manage Proposals</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active">Manage Proposals</li>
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
                            <h3 class="card-title">Proposals List</h3>
                        </div>
                        <div class="card-body table-responsive">
                            @if(session('error'))
                                <div class="alert alert-danger">{{ session('error') }}</div>
                            @endif
                            @if(session('success'))
                                <div class="alert alert-success">{{ session('success') }}</div>
                            @endif

                            <div class="card-body">

                                <form action="/proposals" method="GET">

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
                                        <a href="/proposals" class="btn btn-secondary">Reset Filters</a>
                                        &nbsp;&nbsp;

                                        {{-- <a href="{{ route('unsubscribed.export', request()->query()) }}"
                                            class="btn btn-success">Download CSV</a> --}}
                                    </div>
                                </form>
                            </div>

                            <table class="table table-bordered table-hover">
                                <thead>
                                    <tr>
                                        <!-- Principal Organizer Details -->
                                        <th>Title</th>
                                        <th>First Name</th>
                                        <th>Last Name</th>
                                        <th>Email</th>
                                        <th>Alternative Email</th>
                                        <th>Phone</th>
                                        <th>Affiliation</th>
                                        <th>Address</th>
                                        <th>Country</th>

                                        <!-- Session Details -->
                                        <th>Conference</th>
                                        <th>Mode</th>
                                        <th>Session Title</th>
                                        <th>Introduction</th>
                                        <th>Scope</th>
                                        <th>Speakers</th>
                                        <th>Committee Members</th>
                                        <th>Sponsors</th>
                                        <th>Expected Attendees</th>
                                        <th>Proposed Date</th>
                                        <th>Proposed Place</th>

                                        <!-- Co-organizers -->
                                        <th>Co-organizers</th>

                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($proposals as $proposal)
                                        <tr>
                                            <!-- Principal Organizer Details -->
                                            <td>{{ $proposal->title }}</td>
                                            <td>{{ $proposal->first_name }}</td>
                                            <td>{{ $proposal->last_name }}</td>
                                            <td>{{ $proposal->email }}</td>
                                            <td>{{ $proposal->alt_email }}</td>
                                            <td>{{ $proposal->phone }}</td>
                                            <td>{{ $proposal->affiliation }}</td>
                                            <td>{{ $proposal->address }}</td>
                                            <td>{{ $proposal->country }}</td>

                                            <!-- Session Details -->
                                            <td>{{ $proposal->sessionDetails->conference ?? '' }}</td>
                                            <td>{{ $proposal->sessionDetails->mode ?? '' }}</td>
                                            <td>{{ Str::limit($proposal->sessionDetails->session_title ?? '', 30) }}</td>
                                            <td>{{ Str::limit($proposal->sessionDetails->introduction ?? '', 30) }}</td>
                                            <td>{{ Str::limit($proposal->sessionDetails->scope ?? '', 30) }}</td>
                                            <td>{{ Str::limit($proposal->sessionDetails->speakers ?? '', 30) }}</td>
                                            <td>{{ Str::limit($proposal->sessionDetails->committee_members ?? '', 30) }}</td>
                                            <td>{{ Str::limit($proposal->sessionDetails->sponsors ?? '', 30) }}</td>
                                            <td>{{ $proposal->sessionDetails->expected_attendees ?? '' }}</td>
                                            <td>{{ $proposal->sessionDetails->proposed_date ? date('Y-m-d', strtotime($proposal->sessionDetails->proposed_date)) : '' }}</td>
                                            <td>{{ $proposal->sessionDetails->proposed_place ?? '' }}</td>

                                            <!-- Co-organizers -->
                                            <td>
                                                @foreach($proposal->coOrganizers as $coOrganizer)
                                                    <div class="mb-2">
                                                        {{ $coOrganizer->title }} 
                                                        {{ $coOrganizer->first_name }} 
                                                        {{ $coOrganizer->last_name }}
                                                        <br>
                                                        <small>{{ $coOrganizer->email }}</small>
                                                    </div>
                                                @endforeach
                                            </td>

                                            <!-- Actions -->
                                            <td>
                                                {{-- <div class="btn-group">
                                                    <a href="{{ route('proposals.show', $proposal->id) }}" 
                                                       class="btn btn-sm btn-info">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <a href="{{ route('proposals.edit', $proposal->id) }}" 
                                                       class="btn btn-sm btn-primary">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <form action="{{ route('proposals.destroy', $proposal->id) }}" 
                                                          method="POST" 
                                                          onsubmit="return confirm('Are you sure you want to delete this proposal?');"
                                                          style="display: inline;">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-danger">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </form> --}}
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            @if($proposals->hasPages())
                                <div class="d-flex justify-content-center mt-4">
                                    {{ $proposals->links('vendor.pagination.bootstrap-5') }}
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection

@push('styles')
<style>
    .table td {
        max-width: 200px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
</style>
@endpush