@extends('layouts.admin')

@section('title', 'Edit Package')
@section('page_title', 'Edit Tour Package')

@section('styles')
    <style>
        .itinerary-day-row {
            background-color: #f8fafc;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            padding: 15px;
            margin-bottom: 15px;
            position: relative;
        }
        .btn-remove-day {
            position: absolute;
            top: 10px;
            right: 10px;
        }
    </style>
@endsection

@section('content')

    <div class="glass-card p-4 bg-white shadow-sm" style="border-radius: 16px;">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <h5 class="fw-bold mb-0">Edit Tour Package Form</h5>
            <a href="{{ route('admin.packages.index') }}" class="btn btn-light border btn-sm py-2 px-3" style="border-radius: 8px;"><i class="fa-solid fa-arrow-left me-1"></i>Back</a>
        </div>

        <form action="{{ route('admin.packages.update', $package->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label small fw-bold">Package Name</label>
                    <input type="text" name="name" class="form-control" placeholder="e.g. Bali Paradise Adventure" required value="{{ $package->name }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-bold">Destination</label>
                    <select name="destination_id" class="form-select">
                        <option value="">Select Destination</option>
                        @foreach($destinations as $dest)
                            <option value="{{ $dest->id }}" {{ $package->destination_id == $dest->id ? 'selected' : '' }}>
                                {{ $dest->name }} ({{ $dest->country }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-bold">Price per Person ($)</label>
                    <input type="number" name="price" class="form-control" placeholder="1299" required min="0" value="{{ $package->price }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-bold">Duration (Days)</label>
                    <input type="number" name="duration_days" class="form-control" value="{{ $package->duration_days }}" required min="1">
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-bold">Gallery Images</label>
                    <input type="file" name="gallery[]" class="form-control" multiple>
                    @if($package->gallery && count($package->gallery) > 0)
                        <div class="mt-2 small text-secondary">
                            Current Gallery (will be replaced if you upload new files):
                            <div class="d-flex flex-wrap gap-1 mt-1">
                                @foreach($package->gallery as $img)
                                    <div class="rounded-3 overflow-hidden" style="width: 50px; height: 50px;">
                                        <img src="{{ asset('storage/' . $img) }}" class="w-100 h-100" style="object-fit: cover;">
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

                <div class="col-12">
                    <label class="form-label small fw-bold d-block">Included Services</label>
                    <div class="row g-2">
                        @php 
                            $services = ['Airport Transfers', 'Luxury Accommodation', 'Guided City Tour', 'Daily Breakfast', 'Travel Insurance', 'Local Transport tickets', 'Flight tickets', 'Dinner Cruises'];
                        @endphp
                        @foreach($services as $service)
                            <div class="col-md-3 col-6">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="included_services[]" value="{{ $service }}" id="service-{{ $loop->index }}"
                                        {{ $package->included_services && in_array($service, $package->included_services) ? 'checked' : '' }}>
                                    <label class="form-check-label small" for="service-{{ $loop->index }}">{{ $service }}</label>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="col-12">
                    <label class="form-label small fw-bold">Overview Description</label>
                    <textarea name="description" class="form-control" rows="4" placeholder="Write package overview...">{{ $package->description }}</textarea>
                </div>

                <!-- Dynamic Day-by-Day Itinerary Planner -->
                <div class="col-12 mt-4">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <h5 class="fw-bold mb-0">Daily Schedule Itinerary</h5>
                        <button type="button" class="btn btn-outline-primary btn-sm py-2 px-3" id="btnAddDay" style="border-radius: 8px;"><i class="fa-solid fa-plus me-1"></i>Add Day</button>
                    </div>

                    <div id="itineraryDaysContainer">
                        @if($package->itinerary && count($package->itinerary) > 0)
                            @foreach($package->itinerary as $index => $day)
                                <div class="itinerary-day-row" id="dayRow-{{ $index }}">
                                    <button type="button" class="btn btn-outline-danger btn-sm btn-remove-day" data-id="{{ $index }}" style="border-radius: 8px;"><i class="fa-solid fa-trash"></i></button>
                                    <div class="row g-2">
                                        <div class="col-md-2 col-4">
                                            <label class="form-label small fw-bold">Day</label>
                                            <input type="number" name="itinerary[{{ $index }}][day]" class="form-control" value="{{ $day['day'] ?? $loop->iteration }}" required>
                                        </div>
                                        <div class="col-md-10 col-8">
                                            <label class="form-label small fw-bold">Activity Title</label>
                                            <input type="text" name="itinerary[{{ $index }}][title]" class="form-control" placeholder="Activity Title" value="{{ $day['title'] ?? '' }}" required>
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label small fw-bold">Activity Description</label>
                                            <textarea name="itinerary[{{ $index }}][description]" class="form-control" rows="2" placeholder="Activity Description">{{ $day['description'] ?? '' }}</textarea>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <!-- Fallback first row -->
                            <div class="itinerary-day-row" id="dayRow-0">
                                <button type="button" class="btn btn-outline-danger btn-sm btn-remove-day" data-id="0" style="border-radius: 8px;"><i class="fa-solid fa-trash"></i></button>
                                <div class="row g-2">
                                    <div class="col-md-2 col-4">
                                        <label class="form-label small fw-bold">Day</label>
                                        <input type="number" name="itinerary[0][day]" class="form-control" value="1" required>
                                    </div>
                                    <div class="col-md-10 col-8">
                                        <label class="form-label small fw-bold">Activity Title</label>
                                        <input type="text" name="itinerary[0][title]" class="form-control" placeholder="e.g. Welcome Dinner & Hotel Check-in" required>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label small fw-bold">Activity Description</label>
                                        <textarea name="itinerary[0][description]" class="form-control" rows="2" placeholder="e.g. Flight pick up, welcome dinner at beach side resort..."></textarea>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="col-12 mb-3">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_featured" value="1" id="isFeaturedSwitch" {{ $package->is_featured ? 'checked' : '' }}>
                        <label class="form-check-label fw-bold small" for="isFeaturedSwitch">Mark as Featured Package</label>
                    </div>
                </div>

                <div class="col-12 pt-3 border-top">
                    <button type="submit" class="btn btn-premium py-2 px-5">Update Package</button>
                </div>
            </div>
        </form>
    </div>

@endsection

@section('scripts')
    <script>
        $(document).ready(function() {
            let dayCount = {{ $package->itinerary ? count($package->itinerary) : 1 }};

            $('#btnAddDay').on('click', function() {
                let html = `
                    <div class="itinerary-day-row animate-fade-in-up" id="dayRow-${dayCount}">
                        <button type="button" class="btn btn-outline-danger btn-sm btn-remove-day" data-id="${dayCount}" style="border-radius: 8px;"><i class="fa-solid fa-trash"></i></button>
                        <div class="row g-2">
                            <div class="col-md-2 col-4">
                                <label class="form-label small fw-bold">Day</label>
                                <input type="number" name="itinerary[${dayCount}][day]" class="form-control" value="${dayCount + 1}" required>
                            </div>
                            <div class="col-md-10 col-8">
                                <label class="form-label small fw-bold">Activity Title</label>
                                <input type="text" name="itinerary[${dayCount}][title]" class="form-control" placeholder="Activity Title" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-bold">Activity Description</label>
                                <textarea name="itinerary[${dayCount}][description]" class="form-control" rows="2" placeholder="Activity Description"></textarea>
                            </div>
                        </div>
                    </div>
                `;
                $('#itineraryDaysContainer').append(html);
                dayCount++;
            });

            $(document).on('click', '.btn-remove-day', function() {
                let id = $(this).data('id');
                $(`#dayRow-${id}`).fadeOut(function() {
                    $(this).remove();
                });
            });
        });
    </script>
@endsection
