<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background:#f4f6f9">

<div class="container mt-5">

<h3 class="mb-4">Dashboard Laporan</h3>

<a href="{{ route('create') }}" class="btn btn-success mb-3">+ Tambah</a>

<form method="GET" class="row mb-3">
    <div class="col-md-4">
        <input type="text" name="search" class="form-control" placeholder="Cari...">
    </div>

    <div class="col-md-3">
        <select name="status" class="form-control">
            <option value="">Semua</option>
            <option value="pending">Pending</option>
            <option value="in_progress">Proses</option>
            <option value="completed">Selesai</option>
        </select>
    </div>

    <div class="col-md-2">
        <button class="btn btn-dark">Filter</button>
    </div>
</form>

<table class="table table-bordered bg-white">
<tr>
<th>Karyawan</th>
<th>Alat</th>
<th>Status</th>
<th>Aksi</th>
</tr>

@foreach($reports as $r)
<tr>
<td>{{ $r->employee->name }}</td>
<td>{{ $r->tool_name }}</td>
<td>{{ $r->status }}</td>
<td>
<a href="{{ route('edit',$r->id) }}" class="btn btn-warning btn-sm">Edit</a>

<form action="{{ route('destroy',$r->id) }}" method="POST" style="display:inline">
@csrf @method('DELETE')
<button class="btn btn-danger btn-sm">Hapus</button>
</form>
</td>
</tr>
@endforeach

</table>

{{ $reports->links() }}

</div>
</body>
</html> 