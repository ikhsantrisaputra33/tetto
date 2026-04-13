<form method="POST" action="{{ route('store') }}">
@csrf

<select name="employee_id">
@foreach($employees as $e)
<option value="{{ $e->id }}">{{ $e->name }}</option>
@endforeach
</select>

<input name="tool_name" placeholder="Nama alat">
<textarea name="damage_description"></textarea>
<input type="date" name="report_date">

<select name="status">
<option value="pending">Pending</option>
<option value="in_progress">Proses</option>
<option value="completed">Selesai</option>
</select>

<button>Simpan</button>
</form>