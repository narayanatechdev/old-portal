@extends('layouts.afterlogin')

@section('content')
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Abstract Submission</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item active">Abstract Submission</li>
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

                        <!-- Filter Section Heading with Toggle Icon -->
                        {{-- <div class="row mb-3 card-body">
                            <div class="col-md-12 d-flex justify-content-between">
                                <h3>Filter</h3>
                                <button type="button" id="filter-toggle" class="btn btn-sm btn-outline-secondary">
                                    <i id="filter-icon" class="fa fa-plus"></i> <!-- Initially show "+" icon -->
                                </button>
                            </div>
                        </div> --}}

                        <div class="row mb-3 card-body">
                            <div class="col-md-12 d-flex justify-content-between align-items-center">
                                <!-- Left Side: Submit Abstract Button -->
                               <a href="{{ route('user.abstract.submission') }}" class="btn btn-primary">
                                    <i class="fa fa-plus"></i> Submit Abstract
                                </a>
                                <!-- Right Side: Filter Text + Toggle -->
                                <div class="d-flex align-items-center">
                                    <h5 class="mb-0 mr-2">Filter</h5>
                                    <button type="button" id="filter-toggle" class="btn btn-sm btn-outline-secondary">
                                        <i id="filter-icon" class="fa fa-plus"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Filter Form (Initially hidden) -->
                        <div id="filter-form" class="card-body" style="display: none;">
                            <form action="{{ route('user.abstract.index') }}" method="GET">
                                <!-- First Row: Event, Topic, Present, Status -->
                                <div class="row mb-3">
                                    <!-- Event Filter -->
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="event_id">Event:</label>
                                            <select name="event_id" id="event_id" class="form-control">
                                                <option value="">All Events</option>
                                                @foreach($events as $event)
                                                <option value="{{ $event->id }}" 
                                                    {{ request('event_id') == $event->id ? 'selected' : '' }}>{{ $event->name }}
                                                </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <!-- Topic Filter -->
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="topic_id">Topic:</label>
                                            <select name="topic_id" id="topic_id" class="form-control">
                                                <option value="">All Topics</option>
                                                @foreach($topics as $topic)
                                                <option value="{{ $topic->id }}" 
                                                    {{ request('topic_id') == $topic->id ? 'selected' : '' }}>{{ $topic->title }}
                                                </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <!-- Present Filter -->
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="present_id">Present:</label>
                                            <select name="present_id" id="present_id" class="form-control">
                                                <option value="">All Present Modes</option>
                                                @foreach($presents as $present)
                                                <option value="{{ $present->id }}" 
                                                    {{ request('present_id') == $present->id ? 'selected' : '' }}>{{ $present->title }}
                                                </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <!-- Status Filter -->
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="status_id">Status:</label>
                                            <select name="status_id" id="status_id" class="form-control">
                                                <option value="">All Statuses</option>
                                                @foreach($statuses as $status)
                                                <option value="{{ $status->id }}" 
                                                    {{ request('status_id') == $status->id ? 'selected' : '' }}>{{ $status->name }}
                                                </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <!-- Second Row: Register Number, Email, First Name, Last Name -->
                                <div class="row mb-3">
                                    <!-- Register Number Filter -->
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="registernumber">Register Number:</label>
                                            <input type="text" class="form-control" name="registernumber" 
                                                value="{{ request('registernumber') }}" id="registernumber" 
                                                placeholder="Enter Register Number">
                                        </div>
                                    </div>

                                    <!-- Email Filter -->
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="email">Email:</label>
                                            <input type="text" class="form-control" name="email" 
                                                value="{{ request('email') }}" id="email" 
                                                placeholder="Enter Email">
                                        </div>
                                    </div>

                                    <!-- First Name Filter -->
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="first_name">First Name:</label>
                                            <input type="text" class="form-control" name="first_name" 
                                                value="{{ request('first_name') }}" id="first_name" 
                                                placeholder="Enter First Name">
                                        </div>
                                    </div>

                                    <!-- Last Name Filter -->
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="last_name">Last Name:</label>
                                            <input type="text" class="form-control" name="last_name" 
                                                value="{{ request('last_name') }}" id="last_name" 
                                                placeholder="Enter Last Name">
                                        </div>
                                    </div>
                                </div>

                                <!-- Filter and Reset Buttons -->
                                <div class="d-flex align-items-center mt-2">
                                    <button type="submit" class="btn btn-primary mr-2">Filter</button>
                                    <a href="{{ route('user.abstract.index') }}" class="btn btn-secondary">Reset Filters</a>
                                   
                                </div>
                            </form>
                        </div>

                        <div class="card-body table-responsive1" style="overflow: auto;">
                            <table id="example2" class="table table-bordered table-hover">
                                <thead>
                                    <tr>
                                        <th>Action</th>
                                      
                                        <th>Congress Name</th>
                                        <th>ID</th>
                                        
                                        <th>User Name</th>
                                        <th>Title</th>
                                        <th>Topic</th>
                                        <th>Session</th>
                                        <th>Present</th>
                                        <th>Abstract</th>
                                        <th>Keywords</th>
                                        <th>Authors</th>
                                        <th>Status</th>
                                        <th>Sub Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($abstracts as $abstract)
                                    <form id="revoke-form-{{ $abstract->id }}"
                                        action="{{ route('abstract.revoke', $abstract->id) }}"
                                        method="POST" style="display: none;">
                                        @csrf
                                        @method('PUT')
                                    </form>
                                    <tr>
                                        <td>
                                            <div class="btn-group">
                                                <button type="button" class="btn btn-info">Action</button>
                                                <button type="button" class="btn btn-info dropdown-toggle dropdown-icon"
                                                    data-toggle="dropdown">
                                                    <span class="sr-only">Toggle Dropdown</span>
                                                </button>
                                                <div class="dropdown-menu" role="menu">
                                                     <a class="dropdown-item" href="{{ route('abstract.edit', $abstract->id) }}">Edit Submission
                                                     </a>
                                                    <div class="dropdown-divider"></div>
                                                    @if ($abstract->abstract_file)
                                                    <a class="dropdown-item"
                                                        href="{{ route('download.file', ['type' => 'abstract', 'id' => $abstract->id]) }}">Download
                                                        Graphical Abstract</a>
                                                    @else
                                                    <a class="dropdown-item disabled">No Abstract File</a>
                                                    @endif
                                                    <div class="dropdown-divider"></div>
                                                    @if ($abstract->biography_file)
                                                    <a class="dropdown-item"
                                                        href="{{ route('download.file', ['type' => 'biography', 'id' => $abstract->id]) }}">Download
                                                        Biography</a>
                                                    @else
                                                    <a class="dropdown-item disabled">No Biography File</a>
                                                    @endif
                                                    <div class="dropdown-divider"></div>

                                                     <!-- Revoke Submission -->
                                                    <a href="javascript:void(0)" class="dropdown-item text-danger"
                                                    onclick="confirmRevoke({{ $abstract->id }})">
                                                        Revoke Submission
                                                    </a>
                                                    <div class="dropdown-divider"></div>
                                                    <a class="dropdown-item" 
                                                        href="{{ route('abstracts.exportfile', ['id' => $abstract->id]) }}">
                                                       Download Formatted Abstract File
                                                    </a>

                                                </div>
                                            </div>
                                        </td>

                                       
                                        <td>{{ $abstract->event->name }}</td>
                                        
                                        <td>{{ $abstract->registernumber }}</td>
                                      
                                        <td> {{ $abstract->user->first_name }} {{ $abstract->user->last_name }}</td>
                                        <td>{{ html_entity_decode(strip_tags($abstract->abstract_title)) }}</td>
                                        <td>{{ optional($abstract->topicCongress)->title ?? 'No Topic' }}</td>
                                        <td>{{ optional($abstract->theme)->title ?? 'No Theme' }}</td>
                                        <!-- <td>{{ optional($abstract->SubjectArea)->name ?? 'No SubjectArea' }}</td>
                                        <td>{{ optional($abstract->ResearchField)->name ?? 'No ResearchField' }}</td> -->
                                        <!-- <td>
                                            @if ($abstract->researchDirections && $abstract->researchDirections->count())
                                                <ul class="mb-0 ps-3">
                                                    @foreach ($abstract->researchDirections as $direction)
                                                        <li>{{ $direction->name }}</li>
                                                    @endforeach
                                                </ul>
                                            @else
                                                <span class="text-muted">No research directions</span>
                                            @endif
                                        </td> -->
                                        <td>{{ optional($abstract->mode)->title ?? 'No Mode' }}</td>
                                       <td>
                                            @if (Str::length(strip_tags($abstract->abstract)) > 100)
                                               {{ html_entity_decode(Str::limit(strip_tags($abstract->abstract), 100)) }}
                                                <a href="#" data-bs-toggle="modal" data-bs-target="#abstractModal{{ $abstract->id }}">Read more</a>

                                                <!-- Modal -->
                                                <div class="modal fade" id="abstractModal{{ $abstract->id }}" tabindex="-1" aria-labelledby="abstractModalLabel{{ $abstract->id }}" aria-hidden="true">
                                                    <div class="modal-dialog modal-lg">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title" id="abstractModalLabel{{ $abstract->id }}">Full Abstract</h5>
                                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                            </div>
                                                            <div class="modal-body">
                                                                {!! $abstract->abstract !!}
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @else
                                                {!! $abstract->abstract !!}
                                            @endif
                                        </td>
                                      <td>
                                        @php
                                            $keywords = json_decode($abstract->keywords, true);
                                        @endphp
                                        @if(isset($keywords['keywords']) && is_array($keywords['keywords']))
                                            @foreach($keywords['keywords'] as $keyword)
                                                <span class="badge bg-primary me-1">{{ $keyword }}</span>
                                            @endforeach
                                        @else
                                            —
                                        @endif
                                        </td>
                                       @php
                                            $authorsData = json_decode($abstract->authors, true);
                                        @endphp

                                        <td>
                                            @if(isset($authorsData['authors']) && is_array($authorsData['authors']))
                                            <a href="#" class="text-decoration-none text-primary d-inline-flex align-items-center"
                                                data-bs-toggle="modal" data-bs-target="#authorModal{{ $abstract->id }}">
                                                    <i class="bi bi-person-lines-fill me-1"></i> View Author{{ count($authorsData['authors']) > 1 ? 's' : '' }}
                                            </a>
                                                <!-- <a href="#" data-bs-toggle="modal" data-bs-target="#authorModal{{ $abstract->id }}">
                                                    View Author{{ count($authorsData['authors']) > 1 ? 's' : '' }}
                                                </a> -->

                                                <!-- Modal -->
                                                <div class="modal fade" id="authorModal{{ $abstract->id }}" tabindex="-1" aria-labelledby="authorModalLabel{{ $abstract->id }}" aria-hidden="true">
                                                    <div class="modal-dialog modal-lg modal-dialog-scrollable">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title" id="authorModalLabel{{ $abstract->id }}">Author Details</h5>
                                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                            </div>
                                                            <div class="modal-body">
                                                                @foreach($authorsData['authors'] as $index => $author)
                                                                    <div class="mb-4 p-3 border rounded shadow-sm bg-light">
                                                                        <h6 class="mb-1">Author {{ $index + 1 }} @if(!empty($author['presenting']))<span class="badge bg-success">Presenting</span>@endif</h6>
                                                                        <p class="mb-0"><strong>Name:</strong> {{ $author['first_name'] ?? '' }} {{ $author['last_name'] ?? '' }}</p>
                                                                        <p class="mb-0"><strong>Email:</strong> {{ $author['email'] ?? 'N/A' }}</p>
                                                                        <p class="mb-0"><strong>Affiliation:</strong> {{ implode(', ', $author['affiliations'] ?? []) }}</p>
                                                                        <p class="mb-0"><strong>Biography:</strong></p>
                                                                        <div class="small text-muted">{{ $author['biography'] ?? 'No biography provided.' }}</div>
                                                                    </div>
                                                                @endforeach
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @else
                                                <span class="text-muted">No authors</span>
                                            @endif
                                        </td>

                             
                                        <td>{{ optional($abstract->status)->name ?? 'No Status' }}</td>
                                    
                                        <td>{{ $abstract->created_at }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            <!-- Pagination Controls -->
                            <div class="d-flex justify-content-center mt-4">
                                {{ $abstracts->appends(request()->except('page'))->links('vendor.pagination.bootstrap-5') }}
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
<script>
function confirmRevoke(abstractId) {
    if (confirm("Are you sure you want to revoke this submission?")) {
        document.getElementById('revoke-form-' + abstractId).submit();
    }
}

</script>