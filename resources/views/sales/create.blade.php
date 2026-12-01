@extends('layouts.app')

@section('title', 'Record Sale')

@section('content')

    <h1>Record Daily Sale</h1>

    <div class="card">
        <form method="POST" action="{{ route('sales.store') }}">
            @csrf

            <label>Sale date</label>
            <input type="date" name="sale_date" value="{{ date('Y-m-d') }}" required>

            <label>Meal</label>
            <select name="items[0][meal_id]" required>
                <option value="">Select meal</option>
                @foreach($meals as $meal)
                    <option value="{{ $meal->id }}">
                        {{ $meal->name }} — TZS {{ number_format($meal->selling_price) }}
                    </option>
                @endforeach
            </select>

            <label>Quantity sold</label>
            <input type="number" name="items[0][quantity]" min="1" value="1" required>

            <label>Payment method</label>
            <select name="payment_method">
                <option value="cash">Cash</option>
                <option value="mobile_money">Mobile Money</option>
                <option value="card">Card</option>
                <option value="other">Other</option>
            </select>

            <button type="submit">Save Sale</button>
        </form>
    </div>

@endsection
