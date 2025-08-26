@extends('layouts.afterlogin')

@section('content')
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Edit Event</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{route('events.index')}}">Manage Event</a></li>
                        <li class="breadcrumb-item active">Edit Event</li>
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
                            <form action="{{ route('events.update', $event->id) }}" method="POST"
                                enctype="multipart/form-data">
                                @csrf
                                @method('PUT')
                                <div class="mb-3">
                                    <label for="name" class="form-label">Name</label>
                                    <input type="text" class="form-control" id="name" name="name"
                                        value="{{ old('name', $event->name) }}" required>
                                </div>
                                <div class="mb-3">
                                    <label for="url" class="form-label">URL</label>
                                    <input type="text" class="form-control" id="url" name="url"
                                        value="{{ old('url', $event->url) }}" required>
                                </div>
                                <div class="mb-3">
                                    <label for="emailbannerurl" class="form-label">Email Banner</label>
                                    <input type="file" class="form-control" id="emailbannerurl" name="emailbannerurl"
                                        accept="image/*">
                                    @if ($event->emailbannerurl)
                                    <div class="mt-2">
                                        <img src="{{ asset('storage/' . $event->emailbannerurl) }}" alt="Email Banner"
                                            style="max-width: 200px;">
                                        <a href="{{ asset('storage/' . $event->emailbannerurl) }}" download
                                            class="btn btn-sm btn-primary"><i class="fas fa-download"></i> Download</a>
                                    </div>
                                    @endif
                                </div>
                                <div class="mb-3">
                                    <label for="invitationbanner" class="form-label">Invitation Banner</label>
                                    <input type="file" class="form-control" id="invitationbanner"
                                        name="invitationbanner" accept="image/*">
                                    @if ($event->invitationbanner)
                                    <div class="mt-2">
                                        <img src="{{ asset('storage/' . $event->invitationbanner) }}"
                                            alt="Invitation Banner" style="max-width: 200px;">
                                        <a href="{{ asset('storage/' . $event->invitationbanner) }}" download
                                            class="btn btn-sm btn-primary"><i class="fas fa-download"></i> Download</a>
                                    </div>
                                    @endif
                                </div>
                                <div class="mb-3">
                                    <label for="startNumber" class="form-label">Start Number</label>
                                    <input type="text" class="form-control" id="startNumber" name="startNumber"
                                        value="{{ old('startNumber', $event->startNumber) }}" required>
                                </div>
                                <div class="mb-3">
                                    <label for="nextNumber" class="form-label">Next Number</label>
                                    <input type="text" class="form-control" id="nextNumber" name="nextNumber"
                                        value="{{ old('nextNumber', $event->nextNumber) }}" required>
                                </div>
                                <div class="mb-3">
                                    <label for="invoice_type" class="form-label">Invoice Type</label>
                                    <select class="form-control" id="invoice_type" name="invoice_type" required>
                                        <option value="" disabled {{ old('invoice_type') ? '' : 'selected' }}>Select
                                            Invoice Type
                                        </option>
                                        <option value="1" {{ $event->invoice_type == 1 ? 'selected' : '' }}>VBRI
                                        </option>
                                        <option value="2" {{ $event->invoice_type == 2 ? 'selected' : '' }}>IAAM
                                        </option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="payment_reminder" class="form-label">Payment Reminder</label>
                                    <select class="form-control" id="payment_reminder" name="payment_reminder" required>
                                        <option value="" disabled {{ old('invoice_type') ? '' : 'selected' }}>Select
                                        Payment Reminder Type
                                        </option>
                                        <option value="1" {{ $event->payment_reminder == 1 ? 'selected' : '' }}>Active
                                        </option>
                                        <option value="2" {{ $event->payment_reminder == 2 ? 'selected' : '' }}>Inactive
                                        </option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="sequence" class="form-label">Sequence</label>
                                    <input type="text" class="form-control" id="sequence" name="sequence"
                                    value="{{ old('sequence', $event->sequence) }}" required>
                                </div>
                                <div class="mb-3">
                                    <label for="status" class="form-label">Status</label>
                                    <select class="form-control" id="status" name="status" required>
                                        <option value="1" {{ $event->status == 1 ? 'selected' : '' }}>Active</option>
                                        <option value="0" {{ $event->status == 0 ? 'selected' : '' }}>Inactive</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="eventdate" class="form-label">Event Date</label>
                                    <input type="text" class="form-control" id="eventdate" name="eventdate"
                                        value="{{ old('eventdate', $event->eventdate) }}" required>
                                </div>
                                <button type="submit" class="btn btn-primary">Update</button>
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