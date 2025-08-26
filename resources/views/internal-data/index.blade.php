@extends('layouts.afterlogin')

@section('content')
<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Internal Data</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active">Internal Data</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid h-100">
            <div class="row">
                <div class="col-12">
                    <div class="card h-100">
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

                        <!-- Filter Form -->
                        <div class="card-body">
                            <form action="{{ route('internal.search') }}" method="GET">
                                <div class="d-flex align-items-center">
                                    <!-- Email label -->
                                    <label for="email" class="me-2 mb-0">Email:</label>
                                    
                                    <!-- Email input -->
                                    <div class="col-md-4 me-3">
                                        <input type="text" class="form-control" name="email" 
                                            value="{{ request('email') }}" id="email" 
                                            placeholder="Enter Email">
                                    </div>
                                    
                                    <!-- Buttons -->
                                    <button type="submit" class="btn btn-primary mx-2">Filter</button>
                                    <a href="{{ route('internal.index') }}" type="button" class="btn btn-secondary mx-2">Reset Filters</a>
                                    <a href="{{ route('internal.export') }}" type="button" class="btn btn-success">Download CSV</a>
                                </div>
                            </form>
                        </div>

                        <div class="card-body table-responsive h-100">
                            <table class="table table-bordered table-hover">
                                <thead>
                                    <tr>
                                        <th>Email</th>
                                        <th>Email Domain</th>
                                        <th>Title</th>
                                        <th>Full Name</th>
                                        <th>First Name</th>
                                        <th>Last Name</th>
                                        <th>Country</th>
                                        <th>Affiliation</th>
                                        <th>In Scopus</th>
                                        <th>In WoS</th>
                                        <th>Corresponding Author</th>
                                        <th>Abstract Number</th>
                                        <th>Events Attended</th>
                                        <th>Events Online</th>
                                        <th>Session</th>
                                        <th>Paper Title</th>
                                        <th>Year Stats</th>
                                        <th>IAAM Details</th>
                                        <th>Certificates</th>
                                        <th>Edit</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($internalData as $author)
                                    <tr>
                                        {{-- <td>
                                            <div class="btn-group">
                                                <button type="button" class="btn btn-info">Action</button>
                                                <button type="button" class="btn btn-info dropdown-toggle dropdown-icon"
                                                    data-toggle="dropdown">
                                                    <span class="sr-only">Toggle Dropdown</span>
                                                </button>
                                                <div class="dropdown-menu" role="menu">
                                                    <a href="#" class="dropdown-item author-details" 
                                                       data-id="{{ $author->id }}">View Details</a>
                                                </div>
                                            </div>
                                        </td> --}}
                                        <td>{{ $author->Email }}</td>
                                        <td>{{ $author->email_domain }}</td>
                                        <td>{{ $author->title }}</td>
                                        <td>{{ $author->full_name_final }}</td>
                                        <td>{{ $author->firstname }}</td>
                                        <td>{{ $author->lastname }}</td>
                                        <td>{{ $author->country }}</td>
                                        <td>{{ $author->affiliation }}</td>
                                        <td>{{ $author->in_scopus }}</td>
                                        <td>{{ $author->in_wos }}</td>
                                        <td>{{ $author->in_corrsponding_author }}</td>
                                        <td>{{ $author->in_abstract_number_all }}</td>
                                        <td>{{ $author->events_attended_count }} ({{ $author->events_attended }})</td>
                                        <td>{{ $author->events_Online }}</td>
                                        <td>{{ $author->session }}</td>
                                        <td style="min-width: 200px; width: 200px;">{{ $author->paper_title }}</td>
                                        <td>
                                            @foreach(['2015', '2016', '2017', '2018', '2019', '2020', '2021', '2022', '2023', '2024', '2025'] as $year)
                                                @if($author->{"y$year"})
                                                    {{ $year }}: {{ $author->{"y$year"} }}<br>
                                                @endif
                                            @endforeach
                                        </td>
                                        <td style="min-width: 300px; width: 300px;">
                                            Title: {{ $author->IAAM_Title }}<br>
                                            Citations: {{ $author->IAAM_Citations }}<br>
                                            Fellow: {{ $author->IAAM_Fellow }}<br>
                                            Medal: {{ $author->IAAM_Medal }}<br>
                                            Award: {{ $author->IAAM_Award }}<br>
                                            Citation1: {{ $author->IAAM_Citation1 }}<br>
                                            Citation2: {{ $author->IAAM_Citation2 }}
                                        </td>
                                        <td style="min-width: 200px; width: 200px;">
                                            Type24: {{ $author->Certificate_Type24 }}<br>
                                            Citations: {{ $author->Cittaions_number24 }}<br>
                                            Citation1: {{ $author->Citation1 }}<br>
                                            Citation2: {{ $author->Citation2 }}<br>
                                            Number1: {{ $author->Certificate_Number1 }}<br>
                                            Number2: {{ $author->Certificate_Number2 }}<br>
                                            Number3: {{ $author->Certificate_Number3 }}
                                        </td>
                                        <td>
                                            <a href="{{ route('internal.edit', $author->Email) }}" 
                                               class="btn btn-primary btn-sm">
                                                <i class="fas fa-edit"></i> Edit
                                            </a>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            <div class="d-flex justify-content-center mt-4">
                                {{ $internalData->links('vendor.pagination.bootstrap-5') }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<!-- Author Details Modal -->
<div class="modal fade" id="authorDetailsModal" tabindex="-1" role="dialog" aria-labelledby="authorDetailsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="authorDetailsModalLabel">Author Details</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <!-- Basic Information -->
                <h6 class="font-weight-bold">Basic Information</h6>
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Full Name:</strong> <span id="authorName"></span></p>
                        <p><strong>Email:</strong> <span id="authorEmail"></span></p>
                        <p><strong>Email Domain:</strong> <span id="authorEmailDomain"></span></p>
                        <p><strong>Affiliation:</strong> <span id="authorAffiliation"></span></p>
                        <p><strong>Country:</strong> <span id="authorCountry"></span></p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>In Scopus:</strong> <span id="authorScopus"></span></p>
                        <p><strong>In WoS:</strong> <span id="authorWos"></span></p>
                        <p><strong>Corresponding Author:</strong> <span id="authorCorresponding"></span></p>
                        <p><strong>Abstract Number:</strong> <span id="authorAbstractNumber"></span></p>
                    </div>
                </div>

                <!-- Publication Information -->
                <h6 class="font-weight-bold mt-3">Publication Information</h6>
                <p><strong>Session:</strong> <span id="authorSession"></span></p>
                <p><strong>Paper Title:</strong> <span id="authorPaperTitle"></span></p>

                <!-- IAAM Information -->
                <h6 class="font-weight-bold mt-3">IAAM Information</h6>
                <div id="iaamInfo"></div>

                <!-- Certificate Information -->
                <h6 class="font-weight-bold mt-3">Certificate Information</h6>
                <div id="certificateInfo"></div>

                <!-- Events Information -->
                <h6 class="font-weight-bold mt-3">Events Information</h6>
                <p><strong>Events Attended:</strong> <span id="authorEventsAttended"></span></p>
                <p><strong>Events Online:</strong> <span id="authorEventsOnline"></span></p>

                <!-- Year Statistics -->
                <h6 class="font-weight-bold mt-3">Year Statistics</h6>
                <div id="yearStats"></div>
            </div>
        </div>
    </div>
</div>

<script>
    function confirmDelete() {
        return confirm('Are you sure you want to delete this author?');
    }

    $(document).ready(function() {
        $('.author-details').click(function(e) {
            e.preventDefault();
            var authorId = $(this).data('id');
            // Add AJAX call to fetch author details and populate modal
            $('#authorDetailsModal').modal('show');
        });
    });
</script>

@endsection