@extends('layouts.afterlogin')

@section('content')
<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Edit Internal Data</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('internal.index') }}">Internal Data</a></li>
                        <li class="breadcrumb-item active">Edit</li>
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

                        <div class="card-body">
                            <form action="{{ route('internal.update', $internalData->Email) }}" method="POST">
                                @csrf
                                @method('PUT')

                                <div class="row">
                                    <!-- Basic Information -->
                                    <div class="col-md-6">
                                        <h4>Basic Information</h4>
                                        
                                        <div class="form-group">
                                            <label for="Email">Email</label>
                                            <input type="email" class="form-control" id="Email" name="Email" value="{{ $internalData->Email }}" readonly>
                                        </div>

                                        <div class="form-group">
                                            <label for="email_domain">Email Domain</label>
                                            <input type="text" class="form-control" id="email_domain" name="email_domain" value="{{ $internalData->email_domain }}">
                                        </div>

                                        <div class="form-group">
                                            <label for="title">Title</label>
                                            <input type="text" class="form-control" id="title" name="title" value="{{ $internalData->title }}">
                                        </div>

                                        <div class="form-group">
                                            <label for="full_name_final">Full Name</label>
                                            <input type="text" class="form-control" id="full_name_final" name="full_name_final" value="{{ $internalData->full_name_final }}">
                                        </div>

                                        <div class="form-group">
                                            <label for="firstname">First Name</label>
                                            <input type="text" class="form-control" id="firstname" name="firstname" value="{{ $internalData->firstname }}">
                                        </div>

                                        <div class="form-group">
                                            <label for="lastname">Last Name</label>
                                            <input type="text" class="form-control" id="lastname" name="lastname" value="{{ $internalData->lastname }}">
                                        </div>

                                        <div class="form-group">
                                            <label for="country">Country</label>
                                            <input type="text" class="form-control" id="country" name="country" value="{{ $internalData->country }}">
                                        </div>

                                        <div class="form-group">
                                            <label for="affiliation">Affiliation</label>
                                            <input type="text" class="form-control" id="affiliation" name="affiliation" value="{{ $internalData->affiliation }}">
                                        </div>
                                    </div>

                                    <!-- Status and Events -->
                                    <div class="col-md-6">
                                        <h4>Status and Events</h4>
                                        
                                        <div class="form-group">
                                            <label for="in_scopus">In Scopus</label>
                                            <input type="text" class="form-control" id="in_scopus" name="in_scopus" value="{{ $internalData->in_scopus }}">
                                        </div>

                                        <div class="form-group">
                                            <label for="in_wos">In WoS</label>
                                            <input type="text" class="form-control" id="in_wos" name="in_wos" value="{{ $internalData->in_wos }}">
                                        </div>

                                        <div class="form-group">
                                            <label for="in_corrsponding_author">Corresponding Author</label>
                                            <input type="text" class="form-control" id="in_corrsponding_author" name="in_corrsponding_author" value="{{ $internalData->in_corrsponding_author }}">
                                        </div>

                                        <div class="form-group">
                                            <label for="in_abstract_number_all">Abstract Number</label>
                                            <input type="text" class="form-control" id="in_abstract_number_all" name="in_abstract_number_all" value="{{ $internalData->in_abstract_number_all }}">
                                        </div>

                                        <div class="form-group">
                                            <label for="events_attended">Events Attended</label>
                                            <input type="text" class="form-control" id="events_attended" name="events_attended" value="{{ $internalData->events_attended }}">
                                        </div>

                                        <div class="form-group">
                                            <label for="events_Online">Events Online</label>
                                            <input type="text" class="form-control" id="events_Online" name="events_Online" value="{{ $internalData->events_Online }}">
                                        </div>

                                        <div class="form-group">
                                            <label for="session">Session</label>
                                            <input type="text" class="form-control" id="session" name="session" value="{{ $internalData->session }}">
                                        </div>

                                        <div class="form-group">
                                            <label for="paper_title">Paper Title</label>
                                            <textarea class="form-control" id="paper_title" name="paper_title" rows="3">{{ $internalData->paper_title }}</textarea>
                                        </div>
                                    </div>

                                    <!-- Year Statistics -->
                                    <div class="col-md-6">
                                        <h4>Year Statistics</h4>
                                        @foreach(['2015', '2016', '2017', '2018', '2019', '2020', '2021', '2022', '2023', '2024', '2025'] as $year)
                                            <div class="form-group">
                                                <label for="y{{ $year }}">Year {{ $year }}</label>
                                                <input type="text" class="form-control" id="y{{ $year }}" name="y{{ $year }}" value="{{ $internalData->{'y'.$year} }}">
                                            </div>
                                        @endforeach
                                    </div>

                                    <!-- IAAM Details -->
                                    <div class="col-md-6">
                                        <h4>IAAM Details</h4>
                                        
                                        <div class="form-group">
                                            <label for="IAAM_Title">IAAM Title</label>
                                            <input type="text" class="form-control" id="IAAM_Title" name="IAAM_Title" value="{{ $internalData->IAAM_Title }}">
                                        </div>

                                        <div class="form-group">
                                            <label for="IAAM_Citations">IAAM Citations</label>
                                            <input type="text" class="form-control" id="IAAM_Citations" name="IAAM_Citations" value="{{ $internalData->IAAM_Citations }}">
                                        </div>

                                        <div class="form-group">
                                            <label for="IAAM_Fellow">IAAM Fellow</label>
                                            <input type="text" class="form-control" id="IAAM_Fellow" name="IAAM_Fellow" value="{{ $internalData->IAAM_Fellow }}">
                                        </div>

                                        <div class="form-group">
                                            <label for="IAAM_Medal">IAAM Medal</label>
                                            <input type="text" class="form-control" id="IAAM_Medal" name="IAAM_Medal" value="{{ $internalData->IAAM_Medal }}">
                                        </div>

                                        <div class="form-group">
                                            <label for="IAAM_Award">IAAM Award</label>
                                            <input type="text" class="form-control" id="IAAM_Award" name="IAAM_Award" value="{{ $internalData->IAAM_Award }}">
                                        </div>

                                        <div class="form-group">
                                            <label for="IAAM_Citation1">IAAM Citation 1</label>
                                            <textarea class="form-control" id="IAAM_Citation1" name="IAAM_Citation1" rows="3">{{ $internalData->IAAM_Citation1 }}</textarea>
                                        </div>

                                        <div class="form-group">
                                            <label for="IAAM_Citation2">IAAM Citation 2</label>
                                            <textarea class="form-control" id="IAAM_Citation2" name="IAAM_Citation2" rows="3">{{ $internalData->IAAM_Citation2 }}</textarea>
                                        </div>
                                    </div>

                                    <!-- Certificates -->
                                    <div class="col-md-6">
                                        <h4>Certificates</h4>
                                        
                                        <div class="form-group">
                                            <label for="Certificate_Type24">Certificate Type 24</label>
                                            <input type="text" class="form-control" id="Certificate_Type24" name="Certificate_Type24" value="{{ $internalData->Certificate_Type24 }}">
                                        </div>

                                        <div class="form-group">
                                            <label for="Cittaions_number24">Citations Number 24</label>
                                            <input type="text" class="form-control" id="Cittaions_number24" name="Cittaions_number24" value="{{ $internalData->Cittaions_number24 }}">
                                        </div>

                                        <div class="form-group">
                                            <label for="Citation1">Citation 1</label>
                                            <textarea class="form-control" id="Citation1" name="Citation1" rows="3">{{ $internalData->Citation1 }}</textarea>
                                        </div>

                                        <div class="form-group">
                                            <label for="Citation2">Citation 2</label>
                                            <textarea class="form-control" id="Citation2" name="Citation2" rows="3">{{ $internalData->Citation2 }}</textarea>
                                        </div>

                                        <div class="form-group">
                                            <label for="Certificate_Number1">Certificate Number 1</label>
                                            <input type="text" class="form-control" id="Certificate_Number1" name="Certificate_Number1" value="{{ $internalData->Certificate_Number1 }}">
                                        </div>

                                        <div class="form-group">
                                            <label for="Certificate_Number2">Certificate Number 2</label>
                                            <input type="text" class="form-control" id="Certificate_Number2" name="Certificate_Number2" value="{{ $internalData->Certificate_Number2 }}">
                                        </div>

                                        <div class="form-group">
                                            <label for="Certificate_Number3">Certificate Number 3</label>
                                            <input type="text" class="form-control" id="Certificate_Number3" name="Certificate_Number3" value="{{ $internalData->Certificate_Number3 }}">
                                        </div>
                                    </div>
                                </div>

                                <div class="row mt-4">
                                    <div class="col-12">
                                        <a href="{{ route('internal.index') }}" class="btn btn-secondary">Cancel</a>
                                        <button type="submit" class="btn btn-primary float-right">Update</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection