@extends('layouts.admin')
@section('title', 'Log Aktivitas')
@section('heading', 'Log Aktivitas')

@section('content')
<div class="hr-card p-3">
    <div class="table-responsive">
        <table id="tabelLog" class="table table-hover align-middle w-100">
            <thead><tr><th>No</th><th>Waktu</th><th>User</th><th>Aktivitas</th></tr></thead>
            <tbody>
                @foreach ($logs as $l)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td data-order="{{ $l->created_at->timestamp }}" class="text-nowrap">{{ $l->created_at->format('d-m-Y H:i:s') }}</td>
                        <td>{{ $l->user }}</td>
                        <td>{{ $l->aktivitas }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(function () {
    $('#tabelLog').DataTable({
        pageLength: 10,
        lengthMenu: [10, 25, 50, 100],
        order: [[1, 'desc']],
        pagingType: 'simple_numbers',
        language: window.DT_ID
    });
});
</script>
@endpush
