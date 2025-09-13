@extends('layouts.app')

@section('title', 'Database Backup')

@section('content')
<div class="container mt-5">
    <h2>💾 Database Backup</h2>
    <form action="{{ route('backup.generate') }}" method="POST" class="row g-3">
        @csrf
        <div class="col-md-6">
            <label><strong>Select Backup Type:</strong></label>
            <select name="backup_type" class="form-select" required>
                <option value="full">Full Backup</option>
                <option value="custom">Custom Backup</option>
            </select>
        </div>

        <div class="col-md-6" id="tables-container" style="display:none;">
            <label><strong>Select Tables:</strong></label>
            <div class="form-check">
                @foreach($tables as $table)
                    <input class="form-check-input" type="checkbox" name="tables[]" value="{{ $table }}" id="{{ $table }}">
                    <label class="form-check-label" for="{{ $table }}">{{ $table }}</label><br>
                @endforeach
            </div>
        </div>

        <div class="col-12 mt-3">
            <button type="submit" class="btn btn-success">⬇ Download Backup</button>
        </div>
    </form>
</div>

<script>
document.querySelector('select[name="backup_type"]').addEventListener('change', function() {
    const container = document.getElementById('tables-container');
    if (this.value === 'custom') {
        container.style.display = 'block';
    } else {
        container.style.display = 'none';
    }
});
</script>
@endsection
