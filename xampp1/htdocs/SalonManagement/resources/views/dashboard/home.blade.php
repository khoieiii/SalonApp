@extends('layouts.app')

@section('title', 'Dashboard - OG Salon')

@section('content')

<div class="container-fluid">

    <div class="mb-4">
        <h2 class="fw-bold">Xin chào, {{ Auth::guard('staff')->user()->name }}</h2>
        <p class="text-muted" id="current-date"></p>
    </div>

    @if(session('success'))
        <div class="alert alert-success text-center">{{ session('success') }}</div>
    @endif

    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card text-white bg-primary shadow-sm h-100">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <small>Total Clients</small>
                        <h3 class="mb-0">{{ $totalClients }}</h3>
                    </div>
                    <i class="bi bi-people-fill fs-1 opacity-75"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-success shadow-sm h-100">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <small>Employees</small>
                        <h3 class="mb-0">{{ $totalEmployees }}</h3>
                    </div>
                    <i class="bi bi-person-badge-fill fs-1 opacity-75"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-warning shadow-sm h-100">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <small>Appointments</small>
                        <h3 class="mb-0">{{ $totalAppointments }}</h3>
                    </div>
                    <i class="bi bi-calendar-check-fill fs-1 opacity-75"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-info shadow-sm h-100">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <small>Total Services</small>
                        <h3 class="mb-0">{{ $totalServices }}</h3>
                    </div>
                    <i class="bi bi-scissors fs-1 opacity-75"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card shadow-sm h-100">
                <div class="card-header fw-semibold">Service Segmentation</div>
                <div class="card-body"><canvas id="serviceChart" height="220"></canvas></div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm h-100">
                <div class="card-header fw-semibold">Customer Growth</div>
                <div class="card-body"><canvas id="customerChart" height="220"></canvas></div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm h-100">
                <div class="card-header fw-semibold">Service Booking</div>
                <div class="card-body"><canvas id="bookingChart" height="220"></canvas></div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header fw-semibold">Employee List</div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Name</th><th>Email</th><th>Phone</th><th>Specialty</th><th>Role</th><th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($employees as $employee)
                        <tr>
                            <td>{{ $employee->name }}</td>
                            <td>{{ $employee->email }}</td>
                            <td>{{ $employee->phone ?? 'N/A' }}</td>
                            <td>{{ $employee->specialty ?? 'N/A' }}</td>
                            <td><span class="badge bg-{{ $employee->role == 'admin' ? 'danger' : ($employee->role == 'general' ? 'warning' : 'secondary') }}">{{ ucfirst($employee->role) }}</span></td>
                            <td><span class="badge bg-{{ $employee->active ? 'success' : 'danger' }}">{{ $employee->active ? 'Active' : 'Inactive' }}</span></td>
                        </tr>
                        @empty
                        <tr><td colspan="6" class="text-center text-muted">No employees found</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const serviceCtx = document.getElementById('serviceChart').getContext('2d');
    const serviceData = @json($services->groupBy('category')->map->count());
    new Chart(serviceCtx, {
        type: 'pie',
        data: { labels: Object.keys(serviceData), datasets: [{ data: Object.values(serviceData), backgroundColor: ['#FF6384','#36A2EB','#FFCE56','#4BC0C0','#9966FF'] }] },
        options: { responsive: true, plugins: { legend: { position: 'bottom' } } }
    });

    const customerCtx = document.getElementById('customerChart').getContext('2d');
    new Chart(customerCtx, {
        type: 'line',
        data: { labels: ['Jan','Feb','Mar','Apr','May','Jun'], datasets: [{ label: 'New Customers', data: [12,19,3,5,2,3], borderColor: '#36A2EB', backgroundColor: 'rgba(54,162,235,0.1)', tension: 0.3 }] },
        options: { responsive: true, scales: { y: { beginAtZero: true } } }
    });

    const bookingCtx = document.getElementById('bookingChart').getContext('2d');
    new Chart(bookingCtx, {
        type: 'bar',
        data: { labels: ['Mon','Tue','Wed','Thu','Fri','Sat','Sun'], datasets: [{ label: 'Bookings', data: [12,19,3,5,2,3,7], backgroundColor: '#FF6384' }] },
        options: { responsive: true, scales: { y: { beginAtZero: true } } }
    });
});

function updateDate() {
    const now = new Date();
    document.getElementById('current-date').textContent = "Hôm nay: " + now.toLocaleDateString('vi-VN', { year: 'numeric', month: 'long', day: 'numeric' });
}
updateDate();
</script>
@endpush

@endsection
