@extends('layouts.admin')

@section('title', 'Create Package')
@section('page_title', 'Create Tour Package')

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
            <h5 class="fw-bold mb-0">Tour Package Form</h5>
            <a href="{{ route('admin.packages.index') }}" class="btn btn-light border btn-sm py-2 px-3" style="border-radius: 8px;"><i class="fa-solid fa-arrow-left me-1"></i>Back</a>
        </div>

        <form action="{{ route('admin.packages.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label small fw-bold">Package Name</label>
                    <input type="text" name="name" class="form-control" placeholder="e.g. Bali Paradise Adventure" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-bold">Destination</label>
                    <select name="destination_id" class="form-select">
                        <option value="">Select Destination</option>
                        @foreach($destinations as $dest)
                            <option value="{{ $dest->id }}">{{ $dest->name }} ({{ $dest->country }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-bold">Price per Person ($)</label>
                    <input type="number" name="price" class="form-control" placeholder="1299" required min="0">
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-bold">Duration (Days)</label>
                    <input type="number" name="duration_days" class="form-control" value="5" required min="1">
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-bold">Gallery Images</label>
                    <input type="file" name="gallery[]" class="form-control" multiple>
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
                                    <input class="form-check-input" type="checkbox" name="included_services[]" value="{{ $service }}" id="service-{{ $loop->index }}">
                                    <label class="form-check-label small" for="service-{{ $loop->index }}">{{ $service }}</label>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="col-12">
                    <label class="form-label small fw-bold">Overview Description</label>
                    <textarea name="description" class="form-control" rows="4" placeholder="Write package overview..."></textarea>
                </div>

                <!-- Dynamic Day-by-Day Itinerary Planner -->
                <div class="col-12 mt-4">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <h5 class="fw-bold mb-0">Daily Schedule Itinerary</h5>
                        <button type="button" class="btn btn-outline-primary btn-sm py-2 px-3" id="btnAddDay" style="border-radius: 8px;"><i class="fa-solid fa-plus me-1"></i>Add Day</button>
                    </div>

                    <div id="itineraryDaysContainer">
                        <!-- Day Row Template -->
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
                                    <textarea name="itinerary[0][description]" class="form-control" rows="2" placeholder="e.g. Airport pick up, welcome dinner at beach side resort..."></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12 mb-3">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_featured" value="1" id="isFeaturedSwitch">
                        <label class="form-check-label fw-bold small" for="isFeaturedSwitch">Mark as Featured Package</label>
                    </div>
                </div>

                <div class="col-12 pt-3 border-top">
                    <button type="submit" class="btn btn-premium py-2 px-5">Create Package</button>
                </div>
            </div>
        </form>
    </div>

@endsection

@section('scripts')
    <script>
        $(document).ready(function() {
            let dayCount = 1;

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
