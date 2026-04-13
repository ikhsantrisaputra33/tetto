<form method="POST" action="{{ route('update',$report->id) }}">
@csrf @method('PUT')

<input name="tool_name" value="{{ $report->tool_name }}">

<button>Update</button>
</form>