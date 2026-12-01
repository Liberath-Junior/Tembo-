@extends('layouts.app')

@section('title', 'Ingredient Purchases')

@section('content')

    <h1>Ingredient Purchases</h1>
    <p class="muted">
        Record the ingredients your restaurant buys and the amounts paid.
    </p>

    @if(session('success'))
        <div class="card" style="color: green;">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="card" style="color: red;">
            <strong>Please correct the following:</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card">
        <h3>Record Ingredient Purchase</h3>

        <form method="POST" action="{{ route('ingredients.store') }}">
            @csrf

            <label>Ingredient name</label>
            <input
                type="text"
                name="ingredient_name"
                list="ingredient-list"
                placeholder="e.g. Rice"
                value="{{ old('ingredient_name') }}"
                required
            >

            <datalist id="ingredient-list">
                @foreach($ingredients as $ingredient)
                    <option value="{{ $ingredient->name }}">
                @endforeach
            </datalist>

            <label>Package description</label>
            <input
                type="text"
                name="package_description"
                placeholder="e.g. 25 kg bag, 5 litre container, one crate"
                value="{{ old('package_description') }}"
                required
            >

            <label>Number of packages purchased</label>
            <input
                type="number"
                name="quantity"
                step="0.01"
                min="0.01"
                placeholder="e.g. 2"
                value="{{ old('quantity') }}"
                required
            >

            <label>Total amount paid (TZS)</label>
            <input
                type="number"
                name="total_cost"
                step="0.01"
                min="0.01"
                placeholder="e.g. 140000"
                value="{{ old('total_cost') }}"
                required
            >

            <label>Purchase date</label>
            <input
                type="date"
                name="purchase_date"
                value="{{ old('purchase_date', now()->toDateString()) }}"
                required
            >

            <label>Supplier (optional)</label>
            <input
                type="text"
                name="supplier"
                placeholder="Supplier name"
                value="{{ old('supplier') }}"
            >

            <button type="submit">Record Purchase</button>
        </form>
    </div>

    <div class="card">
        <h3>Purchase History</h3>

        <table>
            <thead>
            <tr>
                <th>Date</th>
                <th>Ingredient</th>
                <th>Package</th>
                <th>Quantity</th>
                <th>Total Paid</th>
                <th>Supplier</th>
            </tr>
            </thead>

            <tbody>
            @forelse($purchases as $purchase)
                <tr>
                    <td>{{ $purchase->purchase_date->format('d M Y') }}</td>
                    <td>{{ $purchase->ingredient->name }}</td>
                    <td>{{ $purchase->package_description ?? 'Legacy record' }}</td>
                    <td>{{ number_format($purchase->quantity, 2) }}</td>
                    <td>
                        TZS {{ number_format($purchase->total_cost, 2) }}
                    </td>
                    <td>{{ $purchase->supplier ?? '—' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">No purchases recorded yet.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

@endsection
