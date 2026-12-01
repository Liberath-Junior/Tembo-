@extends('layouts.app')

@section('title', 'Expenses')

@section('content')

    <h1>Operating Expenses</h1>
    <p class="muted">Record costs involved in running the restaurant.</p>

    <div class="card">
        <h3>Add Expense</h3>

        <form method="POST" action="{{ route('expenses.store') }}">
            @csrf

            <label>Description</label>
            <input type="text" name="description" placeholder="Electricity payment" required>

            <label>Category</label>
            <select name="category" required>
                @foreach([
                    'Rent', 'Salaries', 'Electricity', 'Water',
                    'Transport', 'Charcoal', 'Gas',
                    'Maintenance', 'Other'
                ] as $category)
                    <option value="{{ $category }}">{{ $category }}</option>
                @endforeach
            </select>

            <label>Amount (TZS)</label>
            <input type="number" step="0.01" name="amount" required>

            <label>Expense date</label>
            <input type="date" name="expense_date" value="{{ date('Y-m-d') }}" required>

            <label>Notes</label>
            <textarea name="notes"></textarea>

            <button type="submit">Save Expense</button>
        </form>
    </div>

    <div class="card">
        <h3>Expense History</h3>

        <table>
            <thead>
            <tr>
                <th>Description</th>
                <th>Category</th>
                <th>Date</th>
                <th>Amount</th>
            </tr>
            </thead>
            <tbody>
            @forelse($expenses as $expense)
                <tr>
                    <td>{{ $expense->description }}</td>
                    <td>{{ $expense->category }}</td>
                    <td>{{ $expense->expense_date->format('d M Y') }}</td>
                    <td>TZS {{ number_format($expense->amount, 2) }}</td>
                </tr>
            @empty
                <tr><td colspan="4">No expenses recorded.</td></tr>
            @endforelse
            </tbody>
        </table>

        {{ $expenses->links() }}
    </div>

@endsection
