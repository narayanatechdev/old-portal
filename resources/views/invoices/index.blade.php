@extends('layouts.afterlogin')

@section('content')
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>s
<script>
document.addEventListener('DOMContentLoaded', function () {

    document.body.addEventListener('click', function (e) {

        const btn = e.target.closest('.view-details');
        if (!btn) return;

        e.preventDefault();

        const id = btn.dataset.id;
        const modalEl = document.getElementById('detailsModal');

        if (!modalEl) {
            console.error('detailsModal not found');
            return;
        }

        const modal = new bootstrap.Modal(modalEl);

        fetch(`/registrations/${id}/details`)
            .then(res => {
                if (!res.ok) throw new Error('Failed to load');
                return res.text();
            })
            .then(html => {
                document.getElementById('detailsContent').innerHTML = html;
                modal.show();
            })
            .catch(err => {
                console.error(err);
                document.getElementById('detailsContent').innerHTML =
                    '<div class="alert alert-danger">Failed to load details</div>';
                modal.show();
            });
    });

 
    document.addEventListener('click', function (e) {
    if (e.target.matches('.btn-close')) {
        const modalEl = document.getElementById('detailsModal');
        const modalInstance = bootstrap.Modal.getInstance(modalEl);
        if (modalInstance) {
            modalInstance.hide();
        }
    }
});

   

});
</script>
<div class="container-fluid py-3 content-wrapper">

    <!-- Page Header -->
    <div class="row mb-3">
        <div class="col-md-6">
            <h3 class="fw-bold">Manage Invoices</h3>
        </div>
        <div class="col-md-6 text-md-end">
            <span class="text-muted">Dashboard / Invoices</span>
        </div>
    </div>

    <!-- Filters -->
    <div class="card mb-4 shadow-sm">
        <div class="card-body">
            <form method="GET" action="{{ route('stripe.invoices') }}">
                <div class="row g-3 align-items-end">

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Register Number</label>
                        <input type="text" name="registernumber"
                               value="{{ request('registernumber') }}"
                               class="form-control"
                               placeholder="">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Event</label>
                        <select name="event_id" class="form-select">
                            <option value="">All Events</option>
                            @foreach($events as $event)
                                <option value="{{ $event->id }}"
                                    {{ request('event_id') == $event->id ? 'selected' : '' }}>
                                    {{ $event->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4 d-flex gap-2">
                        <button class="btn btn-primary px-4">
                            <i class="fas fa-filter"></i> Filter
                        </button>

                        <a href="{{ route('stripe.invoices') }}" class="btn btn-outline-secondary px-4">
                            Reset
                        </a>
                    </div>

                </div>
            </form>
        </div>
    </div>

    <!-- Table -->
    <div class="card shadow-sm">
        <div class="card-body table-responsive">

            <table class="table table-bordered align-middle table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Register No</th>
                        <th>Event</th>
                        <th>Amount (€)</th>
                        <th>Status</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>

                <tbody>
                @forelse($registrations as $register)
                    <tr>
                       
                        <td class="fw-semibold">{{ $register->registernumber }}</td>
                        <td>{{ $register->event->name ?? '-' }} ({{$register->event->eventdate}})</td>
                        <td>{{ number_format($register->total_price, 2) }}</td>
                        <td>
                            @if($register->status == 1)
                                <span class="badge bg-success">Paid</span>
                            @else
                                <span class="badge bg-danger">Pending</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <button class="btn btn-sm btn-outline-primary view-details"
                                    data-id="{{ $register->id }}">
                                <i class="fas fa-eye"></i> Details
                            </button>

                            <a href="{{ route('stripe.invoices.view', $register->id) }}"
                               class="btn btn-sm btn-primary ms-1">
                                Pay / View
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">
                            No registrations found
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>

            <div class="mt-3">
                {{ $registrations->links('vendor.pagination.bootstrap-5') }}
            </div>

        </div>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="detailsModal" tabindex="-1">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Registration Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="detailsContent">
                <div class="text-center py-5">
                    <div class="spinner-border text-primary"></div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection