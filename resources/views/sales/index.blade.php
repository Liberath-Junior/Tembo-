@extends('layouts.app')

@section('title', 'Sales')

@section('content')

    <h1>Sales Records</h1>
    <p class="muted">Track daily restaurant sales.</p>

    <a class="btn" href="{{ route('sales.create') }}">+ Record Sale</a>

    <div class="card" style="margin-top:20px">
        <table>
            <thead>
            <tr>
                <th>Date</th>
                <th>Meals sold</th>
                <th>Revenue</th>
            </tr>
            </thead>
            <tbody>
            @forelse($sales as $sale)
                <tr>
                    <td>{{ $sale->sale_date->format('d M Y') }}</td>
                    <td>{{ $sale->items->sum('quantity') }}</td>
                    <td>TZS {{ number_format($sale->total_amount, 2) }}</td>
                </tr>
            @empty
                <tr><td colspan="3">No sales recorded.</td></tr>
            @endforelse
            </tbody>
        </table>

        {{ $sales->links() }}
    </div>

@endsection
