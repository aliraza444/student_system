<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Manage Admissions</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #4361ee;
            --primary-dark: #3a56d4;
            --secondary: #6c757d;
            --success: #28a745;
            --warning: #ffc107;
            --danger: #dc3545;
            --light: #f8f9fa;
            --dark: #343a40;
            --gray-100: #f8f9fa;
            --gray-200: #e9ecef;
            --gray-300: #dee2e6;
            --gray-400: #ced4da;
            --gray-500: #adb5bd;
            --gray-600: #6c757d;
            --gray-700: #495057;
            --gray-800: #343a40;
            --gray-900: #212529;
            --border-radius: 12px;
            --shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            --transition: all 0.3s ease;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #f5f7fb;
            color: var(--gray-800);
            line-height: 1.6;
        }

        .admin-container {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 1.5rem;
        }

        .admin-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid var(--gray-300);
        }

        .admin-title { font-size: 1.75rem; font-weight: 700; color: var(--gray-800); }

        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: white;
            border-radius: var(--border-radius);
            padding: 1.5rem;
            box-shadow: var(--shadow);
            transition: var(--transition);
            position: relative;
            overflow: hidden;
            cursor: pointer;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
        }

        .stat-card::after {
            content: "";
            position: absolute;
            top: var(--y);
            left: var(--x);
            width: 20px;
            height: 20px;
            background: rgba(67, 97, 238, 0.4);
            border-radius: 50%;
            transform: scale(0);
            opacity: 1;
            pointer-events: none;
            animation: ripple 0.6s linear;
        }

        @keyframes ripple {
            to {
                transform: scale(15);
                opacity: 0;
            }
        }

        .stat-title { font-size: 0.9rem; color: var(--gray-600); margin-bottom: 0.5rem; }
        .stat-value { font-size: 2rem; font-weight: 700; color: var(--primary); }

        .applications-card {
            background: white;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            overflow: hidden;
        }

        .card-header {
            padding: 1.5rem;
            border-bottom: 1px solid var(--gray-200);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .card-title { font-size: 1.25rem; font-weight: 600; color: var(--gray-800); }

        .search-box {
            display: flex;
            align-items: center;
            background: var(--gray-100);
            border-radius: 8px;
            padding: 0.5rem 1rem;
        }

        .search-box input {
            border: none;
            background: transparent;
            outline: none;
            margin-left: 0.5rem;
            width: 200px;
        }

        .table-container { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        thead { background-color: var(--gray-100); }

        th {
            padding: 1rem;
            text-align: left;
            font-weight: 600;
            color: var(--gray-700);
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        td { padding: 1rem; border-bottom: 1px solid var(--gray-200); }
        tr:last-child td { border-bottom: none; }
        tr:hover { background-color: var(--gray-100); }

        .status {
            padding: 0.35rem 0.75rem;
            border-radius: 100px;
            font-size: 0.85rem;
            font-weight: 500;
            display: inline-block;
        }
        .status-pending { background: rgba(255,193,7,0.15); color: #d39e00; }
        .status-approved { background: rgba(40,167,69,0.15); color: #28a745; }
        .status-rejected { background: rgba(220,53,69,0.15); color: #dc3545; }

        .action-buttons { display: flex; gap: 0.5rem; }
        .btn {
            display: inline-flex; align-items: center; justify-content: center;
            padding: 0.5rem 1rem; border-radius: 8px;
            font-size: 0.875rem; font-weight: 500;
            cursor: pointer; transition: var(--transition);
            border: none; outline: none;
        }
        .btn-sm { padding: 0.4rem 0.8rem; font-size: 0.8rem; }
        .btn-edit { background: rgba(59,130,246,0.1); color: #3b82f6; }
        .btn-edit:hover { background: rgba(59,130,246,0.2); }
        .btn-delete { background: rgba(220,53,69,0.1); color: #dc3545; }
        .btn-delete:hover { background: rgba(220,53,69,0.2); }
        .btn-icon { margin-right: 0.4rem; }

        .pagination {
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 1.5rem;
            gap: 0.5rem;
        }

        .pagination-btn {
            padding: 0.5rem 1rem;
            border-radius: 8px;
            background: var(--gray-100);
            color: var(--gray-700);
            cursor: pointer;
            transition: var(--transition);
            border: none;
            font-size: 0.9rem;
        }

        .pagination-btn:hover {
            background: var(--gray-200);
        }

        .pagination-btn.active {
            background: var(--primary);
            color: white;
        }

        .pagination-btn:disabled {
            background: var(--gray-300);
            color: var(--gray-500);
            cursor: not-allowed;
        }

        .empty-state { text-align: center; padding: 3rem; color: var(--gray-500); }
        .empty-state i { font-size: 3rem; margin-bottom: 1rem; opacity: 0.5; }
        .empty-state p { font-size: 1.1rem; }

        @media (max-width: 768px) {
            .admin-header { flex-direction: column; align-items: flex-start; }
            .search-box { margin-top: 1rem; width: 100%; }
            .search-box input { width: 100%; }
            .action-buttons { flex-direction: column; }
            th, td { padding: 0.75rem 0.5rem; }
            .pagination { flex-wrap: wrap; }
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <div class="admin-header">
            <h1 class="admin-title">Manage Admissions</h1>
            <div class="search-box">
                <i class="fas fa-search"></i>
                <input type="text" placeholder="Search applications..." id="searchInput">
            </div>
        </div>

        <div class="stats-container">
            <div class="stat-card">
                <div class="stat-title">Total Applications</div>
                <div class="stat-value">{{ $total }}</div>
            </div>
            <div class="stat-card">
                <div class="stat-title">Pending Review</div>
                <div class="stat-value">{{ $pending }}</div>
            </div>
            <div class="stat-card">
                <div class="stat-title">Approved</div>
                <div class="stat-value">{{ $approved }}</div>
            </div>
            <div class="stat-card">
                <div class="stat-title">Rejected</div>
                <div class="stat-value">{{ $rejected }}</div>
            </div>
        </div>

        <div class="card-header">
            <h2 class="card-title">Manage Applications</h2>
            <div>
                <a href="{{ route('admin.index') }}" class="btn btn-sm">All</a>
                <a href="{{ route('admin.index', ['status' => 'approved']) }}" class="btn btn-sm btn-edit">Approved</a>
                <a href="{{ route('admin.index', ['status' => 'rejected']) }}" class="btn btn-sm btn-delete">Rejected</a>
                <a href="{{ route('admin.index', ['status' => 'pending']) }}" class="btn btn-sm" style="background:#ffc107; color:#000;">Pending</a>
            </div>
        </div>

        <div class="applications-card">
            <div class="card-header">
                <h2 class="card-title">Application List</h2>
            </div>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th><th>Name</th><th>Email</th><th>Status</th><th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="applicationsTable">
                        @if ($students->isEmpty())
                            <tr>
                                <td colspan="5">
                                    <div class="empty-state">
                                        <i class="fas fa-inbox"></i>
                                        <p>No applications found.</p>
                                    </div>
                                </td>
                            </tr>
                        @else
                            @foreach ($students as $student)
                                <tr class="application-row">
                                    <td>{{ $student->id }}</td>
                                    <td>{{ $student->name }}</td>
                                    <td>{{ $student->email }}</td>
                                    <td><span class="status status-{{ $student->status }}">{{ ucfirst($student->status) }}</span></td>
                                    <td>
                                        <div class="action-buttons">
                                            <a href="{{ route('admin.edit', $student->id) }}" class="btn btn-edit btn-sm">
                                                <i class="fas fa-edit btn-icon"></i>Edit
                                            </a>
                                            <form action="{{ route('admin.delete', $student->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this application?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-delete btn-sm">
                                                    <i class="fas fa-trash btn-icon"></i>Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        @endif
                    </tbody>
                </table>
            </div>
            <div class="pagination" id="paginationControls">
                <!-- Pagination controls will be dynamically generated -->
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Ripple effect for stat cards
            document.querySelectorAll('.stat-card').forEach(card => {
                card.addEventListener('click', function(e) {
                    let x = e.clientX - e.target.getBoundingClientRect().left;
                    let y = e.clientY - e.target.getBoundingClientRect().top;
                    this.style.setProperty('--x', x + 'px');
                    this.style.setProperty('--y', y + 'px');
                });
            });

            // Pagination
            const rowsPerPage = 8;
            const tableBody = document.querySelector('#applicationsTable');
            const rows = tableBody.querySelectorAll('.application-row');
            const paginationControls = document.querySelector('#paginationControls');
            let currentPage = 1;

            function displayRows(page) {
                const start = (page - 1) * rowsPerPage;
                const end = start + rowsPerPage;

                rows.forEach((row, index) => {
                    row.style.display = (index >= start && index < end) ? '' : 'none';
                });

                updatePaginationControls();
            }

            function updatePaginationControls() {
                const totalPages = Math.ceil(rows.length / rowsPerPage);
                paginationControls.innerHTML = '';

                // Previous button
                const prevButton = document.createElement('button');
                prevButton.className = 'pagination-btn';
                prevButton.textContent = 'Previous';
                prevButton.disabled = currentPage === 1;
                prevButton.addEventListener('click', () => {
                    if (currentPage > 1) {
                        currentPage--;
                        displayRows(currentPage);
                    }
                });
                paginationControls.appendChild(prevButton);

                // Page numbers
                for (let i = 1; i <= totalPages; i++) {
                    const pageButton = document.createElement('button');
                    pageButton.className = 'pagination-btn';
                    pageButton.classList.toggle('active', i === currentPage);
                    pageButton.textContent = i;
                    pageButton.addEventListener('click', () => {
                        currentPage = i;
                        displayRows(currentPage);
                    });
                    paginationControls.appendChild(pageButton);
                }

                // Next button
                const nextButton = document.createElement('button');
                nextButton.className = 'pagination-btn';
                nextButton.textContent = 'Next';
                nextButton.disabled = currentPage === totalPages;
                nextButton.addEventListener('click', () => {
                    if (currentPage < totalPages) {
                        currentPage++;
                        displayRows(currentPage);
                    }
                });
                paginationControls.appendChild(nextButton);
            }

            // Client-side search
            const searchInput = document.querySelector('#searchInput');
            searchInput.addEventListener('keyup', function() {
                const searchTerm = this.value.toLowerCase();
                let visibleRows = 0;

                rows.forEach(row => {
                    const text = row.textContent.toLowerCase();
                    const isVisible = text.includes(searchTerm);
                    row.style.display = isVisible ? '' : 'none';
                    if (isVisible) visibleRows++;
                });

                // Update pagination for filtered results
                currentPage = 1;
                updatePaginationControls();
            });

            // Initial display
            if (rows.length > 0) {
                displayRows(currentPage);
            }
        });
    </script>
</body>
</html>
