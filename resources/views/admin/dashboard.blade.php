<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Admin Dashboard - Volta Game Center</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="/css/styles.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
  <style>
    body {
      background: linear-gradient(135deg, #000510 0%, #001123 40%, #001a33 100%);
      min-height: 100vh;
      padding-top: 80px;
    }
    .navbar {
      border-bottom: none !important;
      box-shadow: none !important;
    }
    /* Admin Navbar Buttons */
    .admin-nav-btn {
      font-size: 0.85rem !important;
      padding: 6px 16px !important;
      border-radius: 20px !important;
      transition: all 0.3s ease;
      display: flex;
      align-items: center;
      gap: 5px;
      border: 1.5px solid var(--secondary) !important;
      text-decoration: none !important;
    }
    .admin-nav-btn::after {
      display: none !important;
    }
    .btn-back-site {
      background: var(--secondary) !important;
      color: #000 !important;
    }
    .btn-back-site:hover {
      background: transparent !important;
      color: var(--secondary) !important;
      transform: translateY(-2px);
    }
    .btn-logout-admin {
      background: transparent !important;
      color: var(--secondary) !important;
    }
    .btn-logout-admin:hover {
      background: var(--secondary) !important;
      color: #000 !important;
      box-shadow: 0 0 15px rgba(0, 195, 222, 0.4);
      transform: translateY(-2px);
    }
    .admin-container {
      max-width: 1400px;
      margin: 0 auto;
      padding: 20px;
    }
    .admin-header {
      background: rgba(0, 17, 35, 0.9);
      border: 2px solid var(--secondary);
      border-radius: 15px;
      padding: 30px;
      margin-bottom: 30px;
    }
    .admin-header h1 {
      color: var(--main);
      margin-bottom: 10px;
    }
    .admin-header h1 span {
      color: var(--secondary);
    }
    .admin-card {
      background: rgba(0, 17, 35, 0.9);
      border: 2px solid rgba(0, 195, 222, 0.3);
      border-radius: 15px;
      padding: 25px;
      margin-bottom: 25px;
    }
    .admin-card h3 {
      color: var(--main);
      margin-bottom: 20px;
      border-bottom: 2px solid var(--secondary);
      padding-bottom: 10px;
    }
    .pc-item {
      background: rgba(0, 195, 222, 0.1);
      border: 1px solid rgba(0, 195, 222, 0.3);
      border-radius: 10px;
      padding: 20px;
      margin-bottom: 15px;
      transition: all 0.3s;
    }
    .pc-item:hover {
      border-color: var(--secondary);
      box-shadow: 0 5px 15px rgba(0, 195, 222, 0.2);
    }
    .form-control, .form-select {
      background: rgba(0, 17, 35, 0.8);
      border: 1px solid rgba(0, 195, 222, 0.3);
      color: var(--main);
    }
    .form-control:focus, .form-select:focus {
      background: rgba(0, 17, 35, 0.9);
      border-color: var(--secondary);
      box-shadow: 0 0 0 0.2rem rgba(0, 195, 222, 0.25);
      color: var(--main);
    }
    .btn-primary {
      background: var(--secondary);
      border: none;
    }
    .btn-primary:hover {
      background: #00a8c0;
    }
    .btn-danger {
      background: #dc3545;
      border: none;
    }
    .status-badge {
      padding: 5px 15px;
      border-radius: 20px;
      font-size: 0.9rem;
      font-weight: 500;
    }
    .status-free { background: rgba(40, 167, 69, 0.2); color: #28a745; }
    .status-pending { background: rgba(255, 193, 7, 0.2); color: #ffc107; }
    .status-taken { background: rgba(220, 53, 69, 0.2); color: #dc3545; }
    
    @media (max-width: 768px) {
      .admin-container {
        padding: 15px;
      }
      .admin-card {
        padding: 20px;
      }
      .pc-item .row {
        flex-direction: column;
      }
      .pc-item .col-md-2 {
        width: 100%;
        margin-top: 10px;
      }
      .table-responsive {
        font-size: 0.9rem;
      }
    }
    .btn-no-bg-hover:hover {
      background-color: transparent !important;
      color: white !important;
      border-color: currentColor !important;
    }
  </style>
</head>
<body>
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top shadow">
    <div class="container-fluid">
      <a class="navbar-brand d-flex align-items-center" href="{{ route('home') }}">
        <img src="https://drive.google.com/thumbnail?id=1tWo0KgPuE7RKwjMpWaxdUZJcen2hjWQr" alt="Logo" class="me-2 rounded-circle" style="height: 40px; width: 40px;">
        <div class="logo-text"><span>Volta </span>Admin</div>
      </a>
      <div class="navbar-nav ms-auto gap-2">
        <a class="nav-link admin-nav-btn btn-back-site" href="{{ route('home') }}">
          <i class="bi bi-house-door"></i> Back to Site
        </a>
        <form action="{{ route('logout') }}" method="POST" class="d-inline">
          @csrf
          <button type="submit" class="nav-link admin-nav-btn btn-logout-admin">
            <i class="bi bi-box-arrow-right"></i> Logout
          </button>
        </form>
      </div>
    </div>
  </nav>

  <div class="admin-container">
    <div class="admin-header">
      <h1>Admin <span>Dashboard</span></h1>
      <p class="text-white-50 mb-0">Manage gaming PCs and reservations</p>
    </div>

    <!-- Active Reservations -->
    <div class="admin-card">
      <h3><i class="bi bi-play-circle"></i> Active & Pending Reservations</h3>
      <div class="table-responsive">
        <table class="table table-dark">
          <thead>
            <tr class="text-center">
              <th>Name</th>
              <th>Phone</th>
              <th>PC</th>
              <th>Start Time</th>
              <th>Status</th>
              <th>Time Info</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            @forelse($activeReservations as $group)
              @php 
                $first = $group->first();
                $isRunning = $first->status === 'approved' && $first->start_time <= now() && $first->end_time > now();
              @endphp
              <tr class="text-center align-middle">
                <td>{{ $first->reservation_name ?? $first->user->name }}</td>
                <td>{{ $first->reservation_phone ?? $first->user->phone ?? 'N/A' }}</td>
                <td>{{ $group->pluck('pc.name')->join(', ') }}</td>
                <td>{{ $first->start_time ? $first->start_time->format('M d, Y H:i') : 'N/A' }}</td>
                <td><span class="status-badge status-{{ $first->status }}">{{ ucfirst($first->status) }}</span></td>
                <td>
                  @if($isRunning)
                    <span class="text-warning"><span class="timer-display" data-target="{{ $first->end_time }}" data-type="end">...</span> left</span>
                  @elseif($first->status === 'approved')
                    <span class="text-info">Starts in: <span class="timer-display" data-target="{{ $first->start_time }}" data-type="start">...</span></span>
                  @else
                    @php
                      $pendingHours = $first->hours ?? 0;
                      $pendingMinutes = $first->minutes ?? 0;
                    @endphp
                    <span class="text-muted">Duration: {{ $pendingHours }}h {{ $pendingMinutes }}min</span>
                  @endif
                </td>
                <td>
                  @if($first->status === 'pending')
                    <button class="btn btn-sm btn-success approve-reservation" data-reservation-id="{{ $first->id }}">
                      <i class="bi bi-check-circle"></i> Approve
                    </button>
                    <button class="btn btn-sm btn-danger deny-reservation" data-reservation-id="{{ $first->id }}">
                      <i class="bi bi-x-circle"></i> Deny
                    </button>
                  @elseif($first->status === 'approved')
                    <button class="btn btn-sm btn-warning cancel-reservation" data-reservation-id="{{ $first->id }}">
                      <i class="bi bi-x-lg"></i> Cancel
                    </button>
                  @endif
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="7" class="text-center text-white-50">No active or pending reservations</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>

    <!-- Recent Reservations -->
    <div class="admin-card">
      <h3><i class="bi bi-clock-history"></i> Recent Reservations</h3>
      <div class="table-responsive">
            <table class="table table-dark">
              <thead>
                <tr class="text-center">
                  <th>Name</th>
                  <th>Phone</th>
                  <th>PC</th>
                  <th>Start Time</th>
                  <th>Duration</th>
                  <th>Status</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
                @forelse($reservations as $group)
                  @php $first = $group->first(); @endphp
                  <tr class="text-center align-middle">
                    <td>{{ $first->reservation_name ?? $first->user->name }}</td>
                    <td>{{ $first->reservation_phone ?? $first->user->phone ?? 'N/A' }}</td>
                    <td>{{ $group->pluck('pc.name')->join(', ') }}</td>
                    <td>{{ $first->start_time ? $first->start_time->format('M d, Y H:i') : 'N/A' }}</td>
                    <td>
                      @php
                        $h = $first->hours ?? 0;
                        $m = $first->minutes ?? 0;
                        $totalMinutes = ($h * 60) + $m;
                        $displayH = floor($totalMinutes / 60);
                        $displayM = round($totalMinutes % 60);
                      @endphp
                      {{ $displayH }}h {{ $displayM }}min
                    </td>
                    <td><span class="status-badge status-{{ $first->status }}">{{ ucfirst($first->status) }}</span></td>
                    <td>
                      @if($first->status === 'pending')
                        <button class="btn btn-sm btn-success approve-reservation" data-reservation-id="{{ $first->id }}">
                          <i class="bi bi-check-circle"></i> Approve
                        </button>
                        <button class="btn btn-sm btn-danger deny-reservation" data-reservation-id="{{ $first->id }}">
                          <i class="bi bi-x-circle"></i> Deny
                        </button>
                      @else
                        <span class="text-white-50">-</span>
                      @endif
                    </td>
                  </tr>
                @empty
                  <tr>
                    <td colspan="7" class="text-center text-white-50">No reservations yet</td>
                  </tr>
                @endforelse
              </tbody>
            </table>
          </div>
      </div>
    </div>

    <!-- PC Status Monitor -->
    <div class="admin-card" style="margin: 0 20px;">
      <h3><i class="bi bi-display"></i> PC Monitor</h3>
      <div class="row g-4 justify-content-center">
        @foreach($pcs as $pc)
          <div class="col-md-3">
            <div class="pc-item h-100 d-flex flex-column justify-content-between p-3" style="min-height: 180px;">
              <div>
                  <div class="d-flex justify-content-between align-items-start mb-3">
                    <h4 class="text-white mb-0">{{ $pc->name }}</h4>
                    <span class="status-badge status-{{ $pc->status }}">{{ ucfirst($pc->status) }}</span>
                  </div>
                  <div class="spec-text small text-white-50 mb-3">{{ $pc->specifications }}</div>
              </div>
              
              <div class="timer-section">
                @if($pc->current_reservation)
                    <div class="alert alert-warning py-2 px-2 m-0 d-flex align-items-center justify-content-center gap-2" role="alert">
                        <i class="bi bi-hourglass-split"></i> 
                        <span class="small fw-bold">Ends: <span class="timer-display" data-target="{{ $pc->current_reservation->end_time }}" data-type="end">...</span></span>
                    </div>
                @elseif($pc->next_reservation)
                    <div class="alert alert-info py-2 px-2 m-0 d-flex align-items-center justify-content-center gap-2 timer-container" role="alert">
                        <i class="bi bi-clock"></i>
                        <span class="small fw-bold">Next: <span class="timer-display" data-target="{{ $pc->next_reservation->start_time }}" data-end="{{ $pc->next_reservation->end_time }}" data-type="start">...</span></span>
                    </div>
                @else
                    <div class="text-center text-white-50 py-2">
                        <small>No Active Bookings</small>
                    </div>
                @endif
              </div>
            </div>
          </div>
        @endforeach
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>


    // Approve Reservation
    document.querySelectorAll('.approve-reservation').forEach(btn => {
      btn.addEventListener('click', async function() {
        const reservationId = this.dataset.reservationId;
        
        try {
          const formData = new FormData();
          formData.append('_token', document.querySelector('meta[name="csrf-token"]').content);
          
          const response = await fetch(`/volta-control/reservations/${reservationId}/approve`, {
            method: 'POST',
            body: formData,
            headers: {
              'X-Requested-With': 'XMLHttpRequest'
            }
          });
          
          const data = await response.json();
          
          if (response.ok) {
            alert('Reservation approved successfully!');
            location.reload();
          } else {
            alert('Error: ' + (data.message || 'Failed to approve reservation'));
          }
        } catch (error) {
          alert('Error: ' + error.message);
        }
      });
    });

    // Deny Reservation
    document.querySelectorAll('.deny-reservation').forEach(btn => {
      btn.addEventListener('click', async function() {
        if (!confirm('Are you sure you want to deny this reservation?')) return;
        
        const reservationId = this.dataset.reservationId;
        
        try {
          const formData = new FormData();
          formData.append('_token', document.querySelector('meta[name="csrf-token"]').content);
          
          const response = await fetch(`/volta-control/reservations/${reservationId}/deny`, {
            method: 'POST',
            body: formData,
            headers: {
              'X-Requested-With': 'XMLHttpRequest'
            }
          });
          
          const data = await response.json();
          
          if (response.ok) {
            alert('Reservation denied');
            location.reload();
          } else {
            alert('Error: ' + (data.message || 'Failed to deny reservation'));
          }
        } catch (error) {
          alert('Error: ' + error.message);
        }
      });
    });
    // PC Timers
    function updateTimers() {
      const now = new Date();
      document.querySelectorAll('.timer-display').forEach(el => {
        const targetDate = new Date(el.dataset.target);
        const diff = targetDate - now;
        
        if (diff <= 0) {
            // Check if this is a "start" timer that has reached 0
            if (el.dataset.type === 'start' && el.dataset.end) {
                // Switch to showing end time countdown
                el.dataset.target = el.dataset.end;
                el.dataset.type = 'end';
                delete el.dataset.end;
                
                // Update parent container styling
                const container = el.closest('.timer-container');
                if (container) {
                    container.classList.remove('alert-info');
                    container.classList.add('alert-warning');
                    const icon = container.querySelector('i');
                    if (icon) {
                        icon.classList.remove('bi-clock');
                        icon.classList.add('bi-hourglass-split');
                    }
                    const label = container.querySelector('.fw-bold');
                    if (label) {
                        label.innerHTML = 'Ends: <span class="timer-display" data-target="' + el.dataset.target + '" data-type="end">...</span>';
                    }
                }
                // Re-run this timer update with new target
                return;
            }
            
            if (el.dataset.type === 'end') el.textContent = "Finished";
            else el.textContent = "Starting now";
            return;
        }
        
        const hours = Math.floor(diff / (1000 * 60 * 60));
        const minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
        
        let text = '';
        if (hours > 0) text += hours + 'h ';
        text += minutes + 'm';
        
        el.textContent = text;
      });
    }
    
    setInterval(updateTimers, 1000);
    updateTimers();

    // Cancel Reservation
    document.querySelectorAll('.cancel-reservation').forEach(btn => {
      btn.addEventListener('click', async function() {
        if (!confirm('Are you sure you want to cancel this reservation? This will free all associated PCs.')) return;
        
        const reservationId = this.dataset.reservationId;
        
        try {
          const formData = new FormData();
          formData.append('_token', document.querySelector('meta[name="csrf-token"]').content);
          
          const response = await fetch(`/volta-control/reservations/${reservationId}/cancel`, {
            method: 'POST',
            body: formData,
            headers: {
              'X-Requested-With': 'XMLHttpRequest'
            }
          });
          
          const data = await response.json();
          
          if (response.ok) {
            alert('Reservation cancelled successfully!');
            location.reload();
          } else {
            alert('Error: ' + (data.message || 'Failed to cancel reservation'));
          }
        } catch (error) {
          alert('Error: ' + error.message);
        }
      });
    });
  </script>
</body>
</html>

