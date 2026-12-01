@extends('layouts.app')

@section('title', 'Add Meal')

@section('content')

    <h1>Add a Meal</h1>
    <p class="muted">Define the meal and the ingredients needed to prepare one serving.</p>

    <div class="card">

        <form method="POST" action="{{ route('meals.store') }}">
            @csrf

            <label>Meal name</label>
            <input type="text" name="name" placeholder="Wali nyama" required>

            <label>Description</label>
            <textarea name="description"></textarea>

            <label>Selling price (TZS)</label>
            <input type="number" name="selling_price" step="0.01" required>

            <h3>Recipe ingredients</h3>

            @forelse($ingredients as $index => $ingredient)
                <div style="border-bottom:1px solid #eee;padding:12px 0">
                    <label>
                        <input
                            type="checkbox"
                            name="ingredients[{{ $index }}][id]"
                            value="{{ $ingredient->id }}"
                            style="width:auto"
                        >
                        <strong>{{ $ingredient->name }}</strong>
                        <span class="muted">({{ $ingredient->unit }})</span>
                    </label>

                    <label>Quantity required per serving</label>
                    <input
                        type="number"
                        step="0.0001"
                        min="0.0001"
                        name="ingredients[{{ $index }}][quantity]"
                        placeholder="e.g. 200"
                    >
                </div>
            @empty
                <p>No ingredients available. Add ingredients first.</p>
            @endforelse

            <button type="submit">Save Meal</button>
        </form>

    </div>
    <script>
        document.querySelectorAll('input[type="checkbox"]').forEach(checkbox => {
            const row = checkbox.closest('div');
            const quantity = row.querySelector('input[type="number"]');

            quantity.disabled = !checkbox.checked;

            checkbox.addEventListener('change', function () {
                quantity.disabled = !this.checked;
                if (!this.checked) quantity.value = '';
            });
        });
    </script>
@endsection
