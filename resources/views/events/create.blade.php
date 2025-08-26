@extends('layouts.afterlogin')

@section('content')
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Add Event</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{route('events.index')}}">Manage Event</a></li>
                        <li class="breadcrumb-item active">Add Event</li>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">

                        <div class="card-header">
                            @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul>
                                    @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                            @endif
                        </div>
                        <div class="card-body">
                       <form action=" {{ route('events.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="mb-3">
                                <label for="name" class="form-label">Event Name</label>
                                <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}"
                                    required>
                            </div>
                            <div class="mb-3">
                                <label for="url" class="form-label">URL 
                                <i class="bi bi-info-circle" data-bs-toggle="tooltip" data-bs-placement="right"
                                title="URL Example: https://www.advancedmaterialscongress.org/europe/"></i>
                                </label>
                                <input type="url" class="form-control" id="url" name="url" value="{{ old('url') }}"
                                    required>
                            </div>
                            <div class="mb-3">
                                <label for="email_banner_url" class="form-label">
                                    Email Banner
                                    <i class="bi bi-info-circle" data-bs-toggle="tooltip" data-bs-placement="right"
                                        title="Recommended size: 773x93px"></i>
                                </label>
                                <input type="file" class="form-control" id="email_banner_url" name="emailbannerurl"
                                    accept="image/*" required>
                            </div>
                            <div class="mb-3">
                                <label for="invitation_banner" class="form-label">Invitation Banner
                                    <i class="bi bi-info-circle" data-bs-toggle="tooltip" data-bs-placement="right"
                                        title="Recommended size: 773x237px"></i>
                                </label>
                                <input type="file" class="form-control" id="invitationbanner" name="invitationbanner"
                                    accept="image/*" required>
                            </div>
                            <div class="mb-3">
                                <label for="start_number" class="form-label">Start Number</label>
                                <input type="text" class="form-control" id="start_number" name="startNumber"
                                    value="{{ old('start_number') }}" required>
                            </div>
                            <div class="mb-3">
                                <label for="next_number" class="form-label">Next Number</label>
                                <input type="text" class="form-control" id="next_number" name="nextNumber"
                                    value="{{ old('next_number') }}" required>
                            </div>

                            <div class="mb-3">
                                <label for="invoice_type" class="form-label">Invoice Type</label>
                                <select class="form-control" id="invoice_type" name="invoice_type" required>
                                    <option value="" disabled {{ old('invoice_type') ? '' : 'selected' }}>Select Invoice Type
                                    </option>
                                    <option value="1" {{ old('invoice_type') == 1 ? 'selected' : '' }}>VBRI</option>
                                    <option value="2" {{ old('invoice_type') == 2 ? 'selected' : '' }}>IAAM</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="sequence" class="form-label">Sequence</label>
                                <input type="text" class="form-control" id="sequence" name="sequence"
                                    value="{{ old('sequence') }}" required>
                            </div>
                            <div class="mb-3">
                                <label for="status" class="form-label">Status</label>
                                <select class="form-control" id="status" name="status" required>
                                    <option value="" disabled {{ old('status') ? '' : 'selected' }}>Select Status
                                    </option>
                                    <option value="1" {{ old('status') == 1 ? 'selected' : '' }}>Active</option>
                                    <option value="0" {{ old('status') == 0 ? 'selected' : '' }}>Inactive</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="event_date" class="form-label">Event Date <i class="bi bi-info-circle"
                                        data-bs-toggle="tooltip" data-bs-placement="right"
                                        title="Recommended Patten: StartDate-EndDate Month Year Example: 24-26 September 2024"></i></label>
                                <input type="text" class="form-control" id="event_date" name="eventdate"
                                    value="{{ old('event_date') }}" required>
                            </div>
                            <button type="submit" class="btn btn-primary">Submit</button>
                            <a href="{{ route('events.index') }}" class="btn btn-secondary">Cancel</a>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
<script>
// Initialize Bootstrap tooltips
document.addEventListener('DOMContentLoaded', function() {
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl)
    })
});
</script>
@endsection