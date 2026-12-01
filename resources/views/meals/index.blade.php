@extends('layouts.app')

@section('title', 'Meals')

@section('content')

    <h1>Menu Management</h1>
    <p class="muted">Manage meals and their selling prices.</p>

    <a class="btn" href="{{ route('meals.create') }}">+ Add New Meal</a>

    <div class="card" style="margin-top:20px">
        <table>
            <thead>
            <tr>
                <th>Meal</th>
                <th>Selling Price</th>
                <th>Ingredients</th>
            </tr>
            </thead>
            <tbody>
            @forelse($meals as $meal)
                <tr>
                    <td>{{ $meal->name }}</td>
                    <td>TZS {{ number_format($meal->selling_price, 2) }}</td>
                    <td>{{ $meal->ingredients->count() }}</td>
                </tr>
            @empty
                <tr><td colspan="3">No meals registered.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

@endsection
