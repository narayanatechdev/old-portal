<style>
.review-row {
    padding: 4px 0;
    border-bottom: 1px dashed #ddd;
}
</style>
@php
    $participant       = json_decode($registration->participant_details ?? '{}', true);
    $organization      = json_decode($registration->organization_details ?? '{}', true);
    $accompanying      = json_decode($registration->accompanying_details ?? '[]', true);
    $prepost           = json_decode($registration->prepost_details ?? '{}', true);
    $participantTours  = json_decode($registration->participant_tours ?? '[]', true);

    $subTotal  = $registration->sub_total ?? 0;
    $adminFee  = round($subTotal * 0.08, 2);
@endphp

<div class="row g-3">

    {{-- ===============================
        PARTICIPANT DETAILS
    =============================== --}}
    <div class="col-12">
        <h6 class="fw-bold">Participant Details</h6>

        <div><strong>Name:</strong>
            {{ trim(($participant['first_name'] ?? '') . ' ' . ($participant['last_name'] ?? '')) ?: '—' }}
        </div>
        <div><strong>Gender:</strong> {{ $participant['gender'] ?? '—' }}</div>
        <div><strong>Date of Birth:</strong> {{ $participant['dob'] ?? '—' }}</div>
        <div><strong>Nationality:</strong> {{ $participant['nationality'] ?? '—' }}</div>
        <div><strong>Meal Preference:</strong> {{ $participant['meal_option'] ?? '—' }}</div>
        <div><strong>Dietary:</strong> {{ $participant['dietary'] ?? '—' }}</div>
    </div>

    <hr>

    {{-- ===============================
        ORGANIZATION DETAILS
    =============================== --}}
    <div class="col-12">
        <h6 class="fw-bold">Organization / Invoice Details</h6>

        @php
            $hasOrg = array_filter($organization ?? []);
        @endphp

        @if(empty($hasOrg))
            <div>No organization details provided</div>
        @else
            @if(!empty($organization['organization']))
                <div><strong>Organization:</strong> {{ $organization['organization'] }}</div>
            @endif
            @if(!empty($organization['department']))
                <div><strong>Department:</strong> {{ $organization['department'] }}</div>
            @endif
            @if(!empty($organization['designation']))
                <div><strong>Position:</strong> {{ $organization['designation'] }}</div>
            @endif
            @if(!empty($organization['vat']))
                <div><strong>VAT:</strong> {{ $organization['vat'] }}</div>
            @endif
            @if(!empty($organization['invoice_notes']))
                <div><strong>Invoice Notes:</strong> {{ $organization['invoice_notes'] }}</div>
            @endif
        @endif
    </div>

    <hr>

    {{-- ===============================
        REGISTRATION & ACCOMMODATION
    =============================== --}}
    <div class="col-12">
        <h6 class="fw-bold">Registration Summary</h6>

        <div><strong>Registration Type:</strong> {{ $registration->reg_name ?? '—' }}</div>
        <div><strong>Registration Price:</strong> €{{ $registration->reg_price ?? 0 }}</div>

        <div class="mt-2">
            <strong>Accommodation:</strong>
            {{ $registration->accommodations_type ?? '—' }}
            ( €{{ $registration->accommodation_price ?? 0 }} )
        </div>
    </div>

    <hr>

    {{-- ===============================
        PARTICIPANT TOURS
    =============================== --}}
    <div class="col-12">
        <h6 class="fw-bold">Participant Tours</h6>

        @if(empty($participantTours))
            <div>No tours selected</div>
        @else
            <ul class="mb-1">
                @foreach($participantTours as $tour)
                    <li>{{ $tour }}</li>
                @endforeach
            </ul>
            <div><strong>Tour Total:</strong> €{{ $registration->tour_price ?? 0 }}</div>
        @endif
    </div>

    <hr>

    {{-- ===============================
        ACCOMPANYING PERSONS
    =============================== --}}
    <div class="col-12">
        <h6 class="fw-bold">Accompanying Persons</h6>

        @if(empty(array_filter($accompanying)))
            <div>No accompanying persons</div>
        @else
            @foreach($accompanying as $i => $p)
                <div class="border rounded p-2 mb-2">
                    <strong>Person {{ $i + 1 }}</strong><br>

                    {{ trim(($p['first_name'] ?? '') . ' ' . ($p['last_name'] ?? '')) ?: '—' }}<br>
                    Gender: {{ $p['gender'] ?? '—' }}<br>
                    Nationality: {{ $p['nationality'] ?? '—' }}<br>
                    Meal: {{ $p['meal'] ?? '—' }}<br>
                    Dinner: {{ !empty($p['dinner']) ? 'Yes' : 'No' }}

                    <div class="mt-1">
                        Tours:
                        @if(!empty($p['tour1']) || !empty($p['tour2']))
                            <ul class="mb-0">
                                @if(!empty($p['tour1'])) <li>Helsinki</li> @endif
                                @if(!empty($p['tour2'])) <li>Stockholm</li> @endif
                            </ul>
                        @else
                            None
                        @endif
                    </div>
                </div>
            @endforeach

            <div><strong>Accompanying Total:</strong>
                €{{ $registration->accompanying_price ?? 0 }}
            </div>
        @endif
    </div>

    <hr>

    {{-- ===============================
        PRE / POST CONFERENCE
    =============================== --}}
    <div class="col-12">
        <h6 class="fw-bold">Pre / Post Conference Services</h6>

        @if(empty(array_filter($prepost)))
            <div>No pre/post services selected</div>
        @else
            <ul class="mb-1">
                @if(!empty($prepost['hotel_before'])) <li>Hotel Before Conference</li> @endif
                @if(!empty($prepost['hotel_after'])) <li>Hotel After Conference</li> @endif
                @if(!empty($prepost['airport_pickup'])) <li>Airport Pickup</li> @endif
                @if(!empty($prepost['airport_drop'])) <li>Airport Drop</li> @endif
                @if(!empty($prepost['dinner_nights']))
                    <li>Dinner Nights: {{ $prepost['dinner_nights'] }}</li>
                @endif
            </ul>

            @if(!empty($prepost['price']))
                <div><strong>Pre/Post Total:</strong> €{{ $prepost['price'] }}</div>
            @endif
        @endif
    </div>

    <hr>

    {{-- ===============================
        TOTALS
    =============================== --}}
    <div class="col-12">
        <h6 class="fw-bold">Payment Summary</h6>

        <div class="review-row d-flex justify-content-between">
            <span>Sub Total</span>
            <strong>€{{ $subTotal }}</strong>
        </div>

        <div class="review-row d-flex justify-content-between">
            <span>Administrative &amp; Processing Fee (8%)</span>
            <strong class="review-adminfee">€{{ number_format($adminFee, 2) }}</strong>
        </div>

        <div class="review-row d-flex justify-content-between mt-1">
            <span class="fw-bold">Grand Total</span>
            <strong class="fs-5 fw-bold">
                €{{ $registration->total_price ?? 0 }}
            </strong>
        </div>
    </div>

</div>

