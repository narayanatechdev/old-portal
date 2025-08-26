@extends('layouts.afterlogin')

@section('content')
<script src="https://cdn.ckeditor.com/4.14.1/standard/ckeditor.js"></script>
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Set Status</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{route('abstracts.index')}}">Membership</a></li>
                        <li class="breadcrumb-item active">Set Status</li>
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
                            <form action="{{ route('membership.updateStatus',['id' => $id]) }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="mb-3">
                                    <label for="status" class="form-label">Status</label>
                                    <select class="form-control" id="status" name="status">
                                        @foreach ($allStatuses as $option)
                                        <option value="{{ $option->id }}" {{ $option->id == $abstract->membership_status_id  ? 'selected' : '' }}>
                                            {{ $option->name }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="membership_fee" class="form-label">Membership Fee</label>
                                    <input type="text" class="form-control" id="membership_fee" name="membership_fee"
                                        value="{{ $membership_fee ?? '' }}">
                                </div>
                                
                                <div class="mb-3">
                                    <label for="subject" class="form-label">Subject</label>
                                    <input type="text" class="form-control" id="subject" name="subject"
                                        value="{{ $subject ?? '' }}">
                                </div>
                                <div class="mb-3">
                                    <label for="subject" class="form-label">Message</label>
                                    <textarea class="form-control" name="editor_content" id="editor" rows="10"
                                        cols="80">{{ old('editor_content', $editor_content) }}</textarea>
                                </div>
                                <div class="mb-3">
                                    <input type="checkbox" name="send_email" id="send_email" value="true"/>
                                    <label for="Send Email" class="form-label">Send Email</label> <br/>

                                    <input type="checkbox" name="send_attachment" id="send_attachment" value="true"/>
                                    <label for="Send Attachment" class="form-label">Send Attachment</label>
                                    <br/>
                                    <a href="{{ route('membership.invoice', ['id' => $id]) }}">Download Invoice</a>
                                  
                                </div>
                                <div class="mb-3">
                                   
                                   
                                </div>
                                <!-- Additional fields and submit button -->
                                <button type="submit" class="btn btn-primary">Submit</button>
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