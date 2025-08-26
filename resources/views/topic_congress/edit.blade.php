@extends('layouts.afterlogin')

@section('content')
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Edit Topic Congress</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('topic_congress.index') }}">Manage Topic Congress</a></li>
                        <li class="breadcrumb-item active">Edit Topic Congress</li>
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
                            <form action="{{ route('topic_congress.update', $topicCongress->id) }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')
                                <div class="mb-3">
                                    <label for="event_id" class="form-label">Event</label>
                                    <select class="form-control" id="event_id" name="event_id" required>
                                        <option value="" disabled>Select Event</option>
                                        @foreach($events as $event)
                                            <option value="{{ $event->id }}" {{ $event->id == $topicCongress->event_id ? 'selected' : '' }}>
                                                {{ $event->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="title" class="form-label">Title</label>
                                    <input type="text" class="form-control" id="title" name="title" value="{{ old('title', $topicCongress->title) }}" required>
                                </div>
                                <div class="mb-3">
                                    <label for="alias_name" class="form-label">Alias Name</label>
                                    <input type="text" class="form-control" id="alias_name" name="alias_name" value="{{ old('alias_name', $topicCongress->alias_name) }}">
                                </div>
                                <div class="mb-3">
                                    <label for="status" class="form-label">Status</label>
                                    <select class="form-control" id="status" name="status" required>
                                        <option value="" disabled>Select Status</option>
                                        <option value="1" {{ old('status', $topicCongress->status) == '1' ? 'selected' : '' }}>Active</option>
                                        <option value="0" {{ old('status', $topicCongress->status) == '0' ? 'selected' : '' }}>Inactive</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="sequence" class="form-label">Sequence</label>
                                    <input type="number" class="form-control" id="sequence" name="sequence" value="{{ old('sequence', $topicCongress->sequence) }}" required>
                                </div>
                                <button type="submit" class="btn btn-primary">Update</button>
                                <a href="{{ route('topic_congress.index') }}" class="btn btn-secondary">Cancel</a>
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
