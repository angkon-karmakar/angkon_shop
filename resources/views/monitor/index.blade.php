@extends('layouts.app')

@section('title', 'MySQL & System Monitor — ' . config('app.name'))

@section('content')
    <div class="container" style="padding-bottom:2rem;">
        <div style="display:flex; flex-wrap:wrap; justify-content:space-between; align-items:center; gap:1rem; margin-bottom:1.2rem;">
            <div>
                <h1 style="margin:0 0 0.25rem;">Live MySQL &amp; Store Monitor</h1>
                <p style="margin:0; color:var(--text-muted);">
                    Inspect your live MySQL database connection, table row counts, and recent product/order records.
                </p>
            </div>
            <a href="{{ route('monitor.index') }}" class="btn btn-primary">Refresh Counts</a>
        </div>

        @if ($dbConnected)
            <div class="notice notice-success">
                <strong>MySQL Connected:</strong> Version <code>{{ $mysqlVersion }}</code> &middot;
                Database <code>{{ config('database.connections.mysql.database') }}</code> &middot;
                PHP <code>{{ PHP_VERSION }}</code> &middot;
                Laravel <code>{{ app()->version() }}</code>
            </div>
        @else
            <div class="notice" style="background:var(--danger-soft); border-color:#fca5a5; color:#991b1b;">
                <strong>MySQL Error:</strong> {{ $dbError }}
            </div>
        @endif

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-label">users</div>
                <div class="stat-value">{{ $counts['users'] }}</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">categories</div>
                <div class="stat-value">{{ $counts['categories'] }}</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">listings</div>
                <div class="stat-value">{{ $counts['listings'] }}</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">orders</div>
                <div class="stat-value">{{ $counts['orders'] }}</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">order_items</div>
                <div class="stat-value">{{ $counts['order_items'] }}</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">sessions / cache / jobs</div>
                <div class="stat-value">{{ $counts['sessions'] }} / {{ $counts['cache'] }} / {{ $counts['jobs'] }}</div>
            </div>
        </div>

        <div class="panel" style="margin-bottom:1.35rem;">
            <h2 style="margin-top:0; font-size:1.1rem;">Recent Products in <code>listings</code></h2>
            @if ($recentListings->isEmpty())
                <p style="color:var(--text-muted); margin-bottom:0;">No rows in <code>listings</code> yet.</p>
            @else
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Title</th>
                                <th>Category</th>
                                <th>Price</th>
                                <th>Status</th>
                                <th>Inspect</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($recentListings as $item)
                                <tr>
                                    <td>{{ $item->id }}</td>
                                    <td>{{ $item->title }}</td>
                                    <td>{{ $item->category?->name ?? '—' }}</td>
                                    <td>${{ number_format((float) $item->price, 2) }}</td>
                                    <td><span class="badge badge-{{ $item->status->value }}">{{ $item->status->label() }}</span></td>
                                    <td><a href="{{ route('listings.show', $item) }}" style="color:var(--primary-hover); font-weight:700;">Open</a></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        <div class="panel">
            <h2 style="margin-top:0; font-size:1.1rem;">Recent Orders in <code>orders</code></h2>
            @if ($recentOrders->isEmpty())
                <p style="color:var(--text-muted); margin-bottom:0;">
                    No orders yet — checkout and UUID receipt generation will be wired in Phase 4.
                </p>
            @else
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Public UUID</th>
                                <th>Buyer</th>
                                <th>Total</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($recentOrders as $order)
                                <tr>
                                    <td>{{ $order->id }}</td>
                                    <td><code>{{ $order->uuid }}</code></td>
                                    <td>{{ $order->buyer?->name ?? '—' }}</td>
                                    <td>${{ number_format((float) $order->total_amount, 2) }}</td>
                                    <td>{{ $order->status->label() }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
@endsection
