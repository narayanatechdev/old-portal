@php
    $participant = json_decode($registration->participant_details, true);
    $org = json_decode($registration->organization_details, true);
@endphp

<div class="row g-4">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h6 class="fw-bold mb-3">Participant</h6>
                <p><strong>Name:</strong> {{ $participant['first_name'] ?? '' }} {{ $participant['last_name'] ?? '' }}</p>
                <p><strong>Gender:</strong> {{ $participant['gender'] ?? '-' }}</p>
                <p><strong>Nationality:</strong> {{ $participant['nationality'] ?? '-' }}</p>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h6 class="fw-bold mb-3">Organization</h6>
                <p><strong>Name:</strong> {{ $org['organization'] ?? '-' }}</p>
                <p><strong>Department:</strong> {{ $org['department'] ?? '-' }}</p>
                <p><strong>VAT:</strong> {{ $org['vat'] ?? '-' }}</p>
            </div>
        </div>
    </div>
</div>
