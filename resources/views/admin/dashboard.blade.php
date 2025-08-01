<x-admin.layout>
    <x-slot name="title">Dashboard</x-slot>
    <x-slot name="heading">Dashboard</x-slot>

    <div class="row">
        @php
            $colors = ['bg-success', 'bg-primary', 'bg-warning', 'bg-info', 'bg-danger', 'bg-secondary'];
            $i = 0;
        @endphp

        @foreach($counts as $property => $data)
            <div class="col-md-4 mb-3">
                <div class="card card-animate {{ $colors[$i % count($colors)] }}">
                    <div class="card-body">
                        <h6 class="fw-medium text-dark mb-3">{{ $property }}</h6>
                        <div class="d-flex justify-content-between">
                            <div>
                                <div class="text-dark">एकूण: {{ $data['total'] ?? 0 }}</div>
                                <div class="text-dark">भाड्याने: {{ $data['rented'] ?? 0 }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @php $i++; @endphp
        @endforeach
    </div>

    <style>
        .card.card-animate {
            transition: all 0.3s ease-in-out;
            border-radius: 1rem;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.15);
        }

        .card.card-animate:hover {
            transform: scale(1.02);
        }

        .card-body {
            min-height: 120px;
        }
    </style>

    @push('scripts')
    @endpush
</x-admin.layout>
