@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Dashboard TelU Hotel</h1>
        <div class="btn-group">
            <a href="{{ route('rooms.index') }}" class="btn btn-outline-primary">
                <i class="fas fa-bed"></i> Kamar
            </a>
            <a href="{{ route('bookings.index') }}" class="btn btn-outline-success">
                <i class="fas fa-calendar-check"></i> Pemesanan
            </a>
            <a href="{{ route('reports.index') }}" class="btn btn-outline-warning">
                <i class="fas fa-chart-line"></i> Laporan
            </a>
        </div>
    </div>

    @php
        $totalRooms = \App\Models\Room::count();
        $availableRooms = \App\Models\Room::where('status', 'available')->count();
        $totalBookings = \App\Models\Booking::count();
    @endphp

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="row text-center">
                <div class="col-md-4 mb-3">
                    <div class="p-3 bg-light rounded">
                        <div class="text-muted small">Total Kamar</div>
                        <div class="h4 mb-0">{{ $totalRooms }}</div>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="p-3 bg-light rounded">
                        <div class="text-muted small">Kamar Tersedia</div>
                        <div class="h4 mb-0 text-success">{{ $availableRooms }}</div>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="p-3 bg-light rounded">
                        <div class="text-muted small">Total Pemesanan</div>
                        <div class="h4 mb-0 text-primary">{{ $totalBookings }}</div>
                    </div>
                </div>
            </div>

            <hr>

            <div class="d-flex justify-content-end">
                <a href="{{ route('bookings.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Tambah Pemesanan
                </a>
            </div>
        </div>
    </div>
</div>
@endsection