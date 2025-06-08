@extends('layouts.web-master')
@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">Payment History</h4>
                    </div>
                    <div class="card-body">
                        <!-- Payment Statistics Section -->
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-body">
                                        <h5 class="card-title">Payment Statistics</h5>
                                        <div class="chart-container"
                                            style="position: relative; height:300px; width:300px; margin: 0 auto;">
                                            <canvas id="paymentStatsChart"></canvas>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-body">
                                        <h5 class="card-title">Payment Summary</h5>
                                        <div class="list-group">
                                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                                Total Payments
                                                <span
                                                    class="badge bg-primary rounded-pill">${{ number_format($totalPayments, 2) }}</span>
                                            </div>
                                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                                Total Received
                                                <span
                                                    class="badge bg-success rounded-pill">${{ number_format($totalReceived, 2) }}</span>
                                            </div>
                                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                                Total Due
                                                <span
                                                    class="badge bg-danger rounded-pill">${{ number_format($totalDue, 2) }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-hover table-striped">
                                <thead class="thead-dark">
                                    <tr>
                                        <th>ID</th>
                                        <th>Amount</th>
                                        <th>Payment Mode</th>
                                        <th>Transaction ID</th>
                                        <th>Created By</th>
                                        <th>Payment Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($payments as $payment)
                                        <tr>
                                            <td>{{ $payment->id }}</td>
                                            <td>
                                                <span class="amount-badge">
                                                    ${{ number_format($payment->amount, 2) }}
                                                </span>
                                            </td>
                                            <td>{{ $payment->paymentMode->mode ?? 'N/A' }}</td>
                                            <td>
                                                <span class="text-muted">
                                                    {{ $payment->transaction_id ?? 'N/A' }}
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge bg-secondary">
                                                    <i class="fas fa-user me-1"></i>
                                                    {{ $payment->user->name ?? 'N/A' }}
                                                </span>
                                            </td>
                                            <td>
                                                <i class="fas fa-calendar-alt text-primary me-1"></i>
                                                {{ $payment->created_at->format('Y-m-d H:i') }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="d-flex justify-content-center mt-4">
                            {{ $payments->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .table th {
            background-color: #f8f9fa;
            font-weight: 600;
        }

        .table td {
            vertical-align: middle;
        }

        .badge {
            padding: 8px 12px;
            font-size: 0.85rem;
        }

        .pagination {
            margin-bottom: 0;
        }

        .card {
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
            border: none;
        }

        .card-header {
            border-bottom: none;
        }

        .amount-badge {
            background-color: #28a745;
            color: white;
            padding: 6px 12px;
            border-radius: 4px;
            font-weight: bold;
            font-size: 1.1rem;
        }

        .list-group-item {
            border-left: none;
            border-right: none;
        }

        .list-group-item:first-child {
            border-top: none;
        }

        .list-group-item:last-child {
            border-bottom: none;
        }

        .chart-container {
            display: flex;
            justify-content: center;
            align-items: center;
        }
    </style>
@endsection

@section('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('paymentStatsChart').getContext('2d');
            new Chart(ctx, {
                type: 'pie',
                data: {
                    labels: ['Total Payments', 'Total Received', 'Total Due'],
                    datasets: [{
                        data: [{{ $totalPayments }}, {{ $totalReceived }}, {{ $totalDue }}],
                        backgroundColor: [
                            '#007bff', // Primary blue
                            '#28a745', // Success green
                            '#dc3545' // Danger red
                        ],
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                boxWidth: 12,
                                padding: 15
                            }
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    let label = context.label || '';
                                    if (label) {
                                        label += ': ';
                                    }
                                    if (context.parsed !== null) {
                                        label += new Intl.NumberFormat('en-US', {
                                            style: 'currency',
                                            currency: 'USD'
                                        }).format(context.parsed);
                                    }
                                    return label;
                                }
                            }
                        }
                    }
                }
            });
        });
    </script>
@endsection
