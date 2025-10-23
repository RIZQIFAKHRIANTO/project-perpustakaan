<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Reservations - Digital Library PPLG</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', 'Segoe UI', sans-serif;
            background: #f8fafc;
            min-height: 100vh;
            display: flex;
            color: #334155;
        }

        /* Sidebar - Simplified */
        .sidebar {
            width: 260px;
            background: #ffffff;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            border-right: 1px solid #e2e8f0;
            position: fixed;
            left: 0;
            top: 0;
            z-index: 1000;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }

        .sidebar h1 {
            color: #1e293b;
            padding: 24px 20px;
            margin: 0;
            font-size: 20px;
            font-weight: 700;
            text-align: center;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            border-bottom: 1px solid #e2e8f0;
        }

        .sidebar h1 i {
            color: #3b82f6;
        }

        .nav-links {
            flex: 1;
            padding: 16px 0;
        }

        .nav-links a {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #64748b;
            text-decoration: none;
            padding: 12px 20px;
            margin: 2px 8px;
            transition: all 0.2s ease;
            border-radius: 8px;
            font-weight: 500;
        }

        .nav-links a:hover {
            background: #f1f5f9;
            color: #1e293b;
        }

        .nav-links a.active {
            background: #3b82f6;
            color: white;
        }

        .nav-links a i {
            width: 18px;
            text-align: center;
            font-size: 16px;
        }

        .logout-container {
            padding: 20px;
            margin-top: auto;
            border-top: 1px solid #e2e8f0;
        }

        .logout-container button {
            width: 100%;
            padding: 12px;
            background: #dc2626;
            border: none;
            color: white;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            border-radius: 8px;
            font-size: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .logout-container button:hover {
            background: #b91c1c;
            transform: translateY(-1px);
        }

        /* Content */
        .content {
            flex: 1;
            margin-left: 260px;
            padding: 24px;
            background: #f8fafc;
        }

        .header {
            background: white;
            color: #1e293b;
            padding: 24px;
            border-radius: 12px;
            margin-bottom: 24px;
            border: 1px solid #e2e8f0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header h1 {
            font-size: 28px;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .header h1 i {
            color: #3b82f6;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 16px;
            margin-bottom: 24px;
        }

        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            text-align: center;
            transition: all 0.2s ease;
        }

        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }

        .stat-card i {
            font-size: 24px;
            margin-bottom: 12px;
            color: #3b82f6;
            display: block;
        }

        .stat-card h3 {
            margin: 0 0 4px 0;
            font-size: 24px;
            font-weight: 700;
            color: #1e293b;
        }

        .stat-card p {
            margin: 0;
            color: #64748b;
            font-size: 12px;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .reservations-table {
            background: white;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            overflow: hidden;
        }

        .table-header {
            background: #f8fafc;
            padding: 16px 24px;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .table-header h3 {
            font-size: 18px;
            font-weight: 600;
            color: #1e293b;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .table-header h3 i {
            color: #3b82f6;
        }

        .filters {
            display: flex;
            gap: 12px;
            align-items: center;
        }

        .filter-select {
            padding: 8px 12px;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            background: white;
            font-size: 14px;
            color: #64748b;
        }

        .reservation-item {
            padding: 20px 24px;
            border-bottom: 1px solid #f1f5f9;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: all 0.2s ease;
        }

        .reservation-item:hover {
            background: #f8fafc;
        }

        .reservation-item:last-child {
            border-bottom: none;
        }

        .reservation-info {
            flex: 1;
        }

        .reservation-title {
            font-weight: 600;
            color: #1e293b;
            font-size: 16px;
            margin-bottom: 4px;
        }

        .reservation-meta {
            color: #64748b;
            font-size: 14px;
            display: flex;
            gap: 16px;
            align-items: center;
        }

        .reservation-user {
            font-weight: 500;
            color: #334155;
        }

        .reservation-date {
            color: #64748b;
        }

        .status-badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
        }

        .status-active {
            background: #dbeafe;
            color: #1d4ed8;
        }

        .status-fulfilled {
            background: #dcfce7;
            color: #166534;
        }

        .status-expired {
            background: #fef3c7;
            color: #92400e;
        }

        .status-cancelled {
            background: #fee2e2;
            color: #dc2626;
        }

        .reservation-actions {
            display: flex;
            gap: 8px;
        }

        .action-btn {
            padding: 8px 12px;
            border: none;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        .btn-primary {
            background: #3b82f6;
            color: white;
        }

        .btn-primary:hover {
            background: #2563eb;
        }

        .btn-success {
            background: #10b981;
            color: white;
        }

        .btn-success:hover {
            background: #059669;
        }

        .btn-warning {
            background: #f59e0b;
            color: white;
        }

        .btn-warning:hover {
            background: #d97706;
        }

        .btn-danger {
            background: #ef4444;
            color: white;
        }

        .btn-danger:hover {
            background: #dc2626;
        }

        .pagination {
            display: flex;
            justify-content: center;
            gap: 8px;
            margin-top: 24px;
        }

        .pagination a, .pagination span {
            padding: 8px 12px;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            text-decoration: none;
            color: #64748b;
            font-size: 14px;
            transition: all 0.2s ease;
        }

        .pagination .active {
            background: #3b82f6;
            color: white;
            border-color: #3b82f6;
        }

        .pagination a:hover {
            background: #f1f5f9;
        }

        .notification {
            position: fixed;
            top: 20px;
            right: 20px;
            background: #10b981;
            color: white;
            padding: 12px 16px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
            z-index: 1001;
            display: none;
            font-weight: 500;
            font-size: 14px;
        }

        .notification.error {
            background: #ef4444;
        }

        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s ease;
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .content {
                margin-left: 0;
            }

            .header {
                flex-direction: column;
                gap: 16px;
                text-align: center;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .reservation-item {
                flex-direction: column;
                gap: 12px;
                align-items: flex-start;
            }

            .reservation-actions {
                width: 100%;
                justify-content: flex-end;
            }
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <h1><i class="fas fa-crown"></i>Admin Panel</h1>
        <div class="nav-links">
            <a href="/dashboard/admin"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
            <a href="/dashboard/admin/kelolauser"><i class="fas fa-users-cog"></i> User Management</a>
            <a href="/dashboard/admin/kelolabuku"><i class="fas fa-book-medical"></i> Book Management</a>
            <a href="/dashboard/admin/logpeminjaman"><i class="fas fa-clipboard-check"></i> Loan Approvals</a>
            <a href="/dashboard/admin/ratingbuku"><i class="fas fa-star-half-alt"></i> Book Ratings</a>
            <a href="/dashboard/admin/reservations" class="active"><i class="fas fa-calendar-check"></i> Reservations</a>
        </div>
        <div class="logout-container">
            <button onclick="confirmLogout()">
                <i class="fas fa-sign-out-alt"></i>
                Logout
            </button>
        </div>
    </div>

    <div class="content">
        <div class="header">
            <h1><i class="fas fa-calendar-check"></i> Book Reservations</h1>
            <div class="stats-grid">
                <div class="stat-card">
                    <i class="fas fa-clock"></i>
                    <h3>{{ $reservations->where('status', 'active')->count() }}</h3>
                    <p>Active</p>
                </div>
                <div class="stat-card">
                    <i class="fas fa-check-circle"></i>
                    <h3>{{ $reservations->where('status', 'fulfilled')->count() }}</h3>
                    <p>Fulfilled</p>
                </div>
                <div class="stat-card">
                    <i class="fas fa-times-circle"></i>
                    <h3>{{ $reservations->where('status', 'expired')->count() + $reservations->where('status', 'cancelled')->count() }}</h3>
                    <p>Closed</p>
                </div>
            </div>
        </div>

        <div class="reservations-table">
            <div class="table-header">
                <h3><i class="fas fa-list"></i> All Reservations</h3>
                <div class="filters">
                    <select class="filter-select" onchange="filterReservations(this.value)">
                        <option value="">All Status</option>
                        <option value="active">Active</option>
                        <option value="fulfilled">Fulfilled</option>
                        <option value="expired">Expired</option>
                        <option value="cancelled">Cancelled</option>
                    </select>
                </div>
            </div>

            @forelse($reservations as $reservation)
            <div class="reservation-item" data-status="{{ $reservation->status }}">
                <div class="reservation-info">
                    <div class="reservation-title">{{ $reservation->buku->judul ?? 'Book Not Found' }}</div>
                    <div class="reservation-meta">
                        <span class="reservation-user">
                            <i class="fas fa-user"></i> {{ $reservation->user->nama_lengkap ?? 'User Not Found' }}
                        </span>
                        <span class="reservation-date">
                            <i class="fas fa-calendar"></i> {{ $reservation->reservation_date->format('M d, Y') }}
                        </span>
                        <span class="reservation-date">
                            <i class="fas fa-clock"></i> Expires: {{ $reservation->expiration_date->format('M d, Y') }}
                        </span>
                        @if($reservation->notes)
                        <span class="reservation-date">
                            <i class="fas fa-sticky-note"></i> {{ Str::limit($reservation->notes, 30) }}
                        </span>
                        @endif
                    </div>
                </div>
                <div class="reservation-actions">
                    <span class="status-badge status-{{ $reservation->status }}">
                        {{ ucfirst($reservation->status) }}
                    </span>

                    @if($reservation->status === 'active')
                    <form method="POST" action="{{ route('reservations.update', $reservation) }}" style="display: inline;">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="status" value="fulfilled">
                        <button type="submit" class="action-btn btn-success" onclick="return confirm('Mark this reservation as fulfilled?')">
                            <i class="fas fa-check"></i> Fulfill
                        </button>
                    </form>

                    <form method="POST" action="{{ route('reservations.update', $reservation) }}" style="display: inline;">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="status" value="expired">
                        <button type="submit" class="action-btn btn-warning" onclick="return confirm('Mark this reservation as expired?')">
                            <i class="fas fa-clock"></i> Expire
                        </button>
                    </form>
                    @endif

                    <form method="POST" action="{{ route('reservations.destroy', $reservation) }}" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="action-btn btn-danger" onclick="return confirm('Delete this reservation?')">
                            <i class="fas fa-trash"></i> Delete
                        </button>
                    </form>
                </div>
            </div>
            @empty
            <div class="reservation-item">
                <div class="reservation-info">
                    <div class="reservation-title" style="color: #64748b; font-style: italic;">No reservations found</div>
                </div>
            </div>
            @endforelse
        </div>

        @if($reservations->hasPages())
        <div class="pagination">
            {{ $reservations->links() }}
        </div>
        @endif
    </div>

    <div class="notification" id="notification"></div>

    <script>
        function confirmLogout() {
            if (confirm('Are you sure you want to logout?')) {
                document.querySelector('form[action="{{ route("logout") }}"]').submit();
            }
        }

        function filterReservations(status) {
            const items = document.querySelectorAll('.reservation-item');
            items.forEach(item => {
                if (!status || item.dataset.status === status) {
                    item.style.display = 'flex';
                } else {
                    item.style.display = 'none';
                }
            });
        }

        // Show notification if there's a message
        @if(session('success'))
            document.addEventListener('DOMContentLoaded', function() {
                document.getElementById('notification').textContent = '{{ session("success") }}';
                document.getElementById('notification').style.display = 'block';
                setTimeout(() => {
                    document.getElementById('notification').style.display = 'none';
                }, 5000);
            });
        @endif

        @if(session('error'))
            document.addEventListener('DOMContentLoaded', function() {
                document.getElementById('notification').textContent = '{{ session("error") }}';
                document.getElementById('notification').classList.add('error');
                document.getElementById('notification').style.display = 'block';
                setTimeout(() => {
                    document.getElementById('notification').style.display = 'none';
                }, 5000);
            });
        @endif
    </script>

    <form method="POST" action="{{ route('logout') }}" style="display: none;">
        @csrf
    </form>
</body>
</html>
