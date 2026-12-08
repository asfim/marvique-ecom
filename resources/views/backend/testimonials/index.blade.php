@extends('layouts.backend.app')

@section('title', 'Testimonial')

@section('content')
@php
    $adminEmail = Auth::guard('admin')->user()->email;
@endphp

<div class="dash-topbar d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h4 class="fw-bold text-dark mb-1">Testimonial (Street Creed Showcase)</h4>
        <p class="text-muted small mb-0">Manage customer testimonials bound directly to the Street Creed section on the homepage.</p>
    </div>

    <div class="d-flex flex-wrap align-items-center gap-2">
        <a href="{{ route('admin.settings.homepage', ['tab' => 'home_sections_config']) }}" class="dash-action-link">
            <i class="bi bi-sliders"></i> Section Title Settings
        </a>
        <a href="{{ route('home') }}" target="_blank" class="dash-action-link">
            <i class="bi bi-box-arrow-up-right"></i> Preview Home
        </a>
        <div class="dropdown ms-1">
            <a href="#" class="user-chip dropdown-toggle" data-bs-toggle="dropdown">
                <img src="https://placehold.co/32x32/0f172a/fff?text={{ strtoupper(substr($adminEmail, 0, 1)) }}" class="rounded-circle" alt="Admin">
                <span>
                    <span class="name d-block">{{ $adminEmail }}</span>
                    <span class="role">Administrator</span>
                </span>
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item" href="{{ route('home') }}"><i class="bi bi-globe me-2"></i>Visit Site</a></li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button type="submit" class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-2"></i>Logout</button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger mb-4">
        <ul class="mb-0 ps-3 small">
            @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="row g-4">
    {{-- Add New Testimonial --}}
    <div class="col-lg-4">
        <div class="stat-card">
            <h5 class="fw-bold text-dark mb-1"><i class="bi bi-plus-circle text-danger me-1"></i> Add Testimonial</h5>
            <p class="text-muted small mb-3">Added testimonials appear live in Street Creed on the homepage.</p>

            <form method="POST" action="{{ route('admin.testimonials.store') }}" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Customer Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control" value="{{ old('name') }}" placeholder="e.g. Tanvir Ahmed" required>
                </div>

                <div class="row g-2 mb-3">
                    <div class="col-7">
                        <label class="form-label">Badge / Role</label>
                        <input type="text" name="role" class="form-control" value="{{ old('role', 'Verified Buyer') }}" placeholder="Verified Buyer">
                    </div>
                    <div class="col-5">
                        <label class="form-label">Rating</label>
                        <select name="rating" class="form-select">
                            @for($r = 5; $r >= 1; $r--)
                                <option value="{{ $r }}" {{ (int) old('rating', 5) === $r ? 'selected' : '' }}>{{ $r }} Stars</option>
                            @endfor
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Customer / Look Photo</label>
                    <input type="file" name="image" class="form-control" accept="image/*">
                    <div class="form-text small">Optional square thumbnail for the Street Creed card.</div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Review Quote <span class="text-danger">*</span></label>
                    <textarea name="comment" rows="3" class="form-control" placeholder="Write the customer review..." required>{{ old('comment') }}</textarea>
                </div>

                <div class="form-check form-switch mb-3">
                    <input class="form-check-input" type="checkbox" name="is_active" value="1" id="newTestiActive" checked>
                    <label class="form-check-label small fw-semibold" for="newTestiActive">Active on Homepage</label>
                </div>

                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-check2-circle me-1"></i> Save Testimonial
                </button>
            </form>
        </div>
    </div>

    {{-- Bound Testimonials List --}}
    <div class="col-lg-8">
        <div class="stat-card">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                <div>
                    <h5 class="fw-bold text-dark mb-1"><i class="bi bi-chat-square-quote-fill text-danger me-1"></i> Bound Street Creed Testimonials</h5>
                    <p class="text-muted small mb-0">
                        @if(count($testimonials) > 0)
                            Showing <strong>{{ count($testimonials) }}</strong> custom testimonials. Active items bind directly to Street Creed.
                        @else
                            No custom testimonials added yet — currently showing automatic reviews fallback on Street Creed.
                        @endif
                    </p>
                </div>
                <span class="badge bg-dark px-3 py-2">{{ count($testimonials) }} Total</span>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th style="width: 72px;">Order</th>
                            <th>Customer</th>
                            <th>Rating</th>
                            <th>Quote</th>
                            <th>Status</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($testimonials as $idx => $item)
                            @php
                                $itemId = $item['id'] ?? '';
                                $isActive = (bool) ($item['is_active'] ?? true);
                                $thumb = !empty($item['image'])
                                    ? asset('storage/' . $item['image'])
                                    : asset('frontend/images/hodie-1.jpeg');
                            @endphp
                            <tr>
                                <td>
                                    <div class="d-flex gap-1">
                                        <form method="POST" action="{{ route('admin.testimonials.update', $itemId) }}">
                                            @csrf
                                            @method('PUT')
                                            <button type="submit" name="move" value="up" class="btn btn-sm btn-light border px-2 py-0" {{ $idx === 0 ? 'disabled' : '' }} title="Move Up">
                                                <i class="bi bi-arrow-up"></i>
                                            </button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.testimonials.update', $itemId) }}">
                                            @csrf
                                            @method('PUT')
                                            <button type="submit" name="move" value="down" class="btn btn-sm btn-light border px-2 py-0" {{ $idx === count($testimonials) - 1 ? 'disabled' : '' }} title="Move Down">
                                                <i class="bi bi-arrow-down"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <img src="{{ $thumb }}" alt="{{ $item['name'] ?? '' }}" class="rounded-2 border object-fit-cover" style="width: 42px; height: 42px;">
                                        <div>
                                            <div class="fw-semibold text-dark small">{{ $item['name'] ?? '' }}</div>
                                            <div class="text-muted" style="font-size: 11px;">{{ $item['role'] ?? 'Verified Buyer' }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-warning small text-nowrap">
                                    {{ str_repeat('★', (int) ($item['rating'] ?? 5)) }}
                                </td>
                                <td class="small text-muted" style="max-width: 240px;">
                                    {{ \Illuminate\Support\Str::limit($item['comment'] ?? '', 85) }}
                                </td>
                                <td>
                                    <form method="POST" action="{{ route('admin.testimonials.update', $itemId) }}">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="toggle_active" value="1">
                                        <button type="submit" class="badge border-0 {{ $isActive ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary' }}">
                                            {{ $isActive ? 'Active' : 'Hidden' }}
                                        </button>
                                    </form>
                                </td>
                                <td class="text-end text-nowrap">
                                    <button
                                        type="button"
                                        class="btn btn-sm btn-outline-primary px-2 py-1"
                                        data-bs-toggle="modal"
                                        data-bs-target="#editTestimonialModal_{{ $idx }}"
                                        title="Edit"
                                    >
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <form method="POST" action="{{ route('admin.testimonials.destroy', $itemId) }}" class="d-inline" onsubmit="return confirm('Delete this testimonial?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger px-2 py-1" title="Delete">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    No custom testimonials added yet. Add your first testimonial on the left to bind it to Street Creed!
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- Edit Modals --}}
@foreach($testimonials as $idx => $item)
    <div class="modal fade" id="editTestimonialModal_{{ $idx }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form method="POST" action="{{ route('admin.testimonials.update', $item['id'] ?? '') }}" enctype="multipart/form-data" class="modal-content">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Edit Testimonial</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Customer Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" value="{{ $item['name'] ?? '' }}" required>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-7">
                            <label class="form-label">Badge / Role</label>
                            <input type="text" name="role" class="form-control" value="{{ $item['role'] ?? 'Verified Buyer' }}">
                        </div>
                        <div class="col-5">
                            <label class="form-label">Rating</label>
                            <select name="rating" class="form-select">
                                @for($r = 5; $r >= 1; $r--)
                                    <option value="{{ $r }}" {{ (int) ($item['rating'] ?? 5) === $r ? 'selected' : '' }}>{{ $r }} Stars</option>
                                @endfor
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Replace Photo (Optional)</label>
                        <input type="file" name="image" class="form-control" accept="image/*">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Review Quote <span class="text-danger">*</span></label>
                        <textarea name="comment" rows="3" class="form-control" required>{{ $item['comment'] ?? '' }}</textarea>
                    </div>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_active" value="1" id="editActive_{{ $idx }}" {{ ($item['is_active'] ?? true) ? 'checked' : '' }}>
                        <label class="form-check-label small fw-semibold" for="editActive_{{ $idx }}">Active on Homepage</label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
@endforeach
@endsection
