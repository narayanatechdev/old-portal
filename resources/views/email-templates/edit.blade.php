@extends('layouts.afterlogin')

@section('content')
<script src="https://cdn.ckeditor.com/4.14.1/standard/ckeditor.js"></script>
<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Edit Email Template</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('email-templates.index') }}">Manage Email Templates</a></li>
                        <li class="breadcrumb-item active">Edit Email Template</li>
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
                            <form action="{{ route('email-templates.update', $emailTemplate->id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <div class="mb-3">
                                    <label for="reminder_type" class="form-label">Reminder Type</label>
                                    <input type="text" class="form-control" id="reminder_type" name="reminder_type" value="{{ old('reminder_type', $emailTemplate->reminder_type) }}" required>
                                </div>
                                <div class="mb-3">
                                    <label for="subject" class="form-label">Subject</label>
                                    <input class="form-control" id="subject" name="subject" type="text" required value="{{ old('subject', $emailTemplate->subject) }}"/>
                                </div>
                                <!-- <div class="mb-3">
                                    <label for="content" class="form-label">Content</label>
                                    <textarea class="form-control" id="content" name="content" rows="5" required>{{ old('content', $emailTemplate->content) }}</textarea>
                                </div> -->
                                <div class="mb-3">
                                    <label for="subject" class="form-label">Message</label>
                                    <textarea class="form-control" name="content" id="editor" rows="10"
                                        cols="80">{{ old('content', $emailTemplate->content) }}</textarea>
                                </div>
                                <div class="mb-3">
                                    <label for="status" class="form-label">Status</label>
                                    <select class="form-control" id="status" name="status" required>
                                        <option value="" disabled>Select Status</option>
                                        <option value="1" {{ $emailTemplate->status == 1 ? 'selected' : '' }}>Active</option>
                                        <option value="2" {{ $emailTemplate->status == 2 ? 'selected' : '' }}>Inactive</option>
                                    </select>
                                </div>
                                <button type="submit" class="btn btn-primary">Update</button>
                                <a href="{{ route('email-templates.index') }}" class="btn btn-secondary">Cancel</a>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
<script>
document.addEventListener('DOMContentLoaded', function() {
    CKEDITOR.replace('editor');
});
</script>
@endsection
