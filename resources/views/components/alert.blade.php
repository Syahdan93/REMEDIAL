@if ($errors->any())
<div class="alert alert-danger">
    <strong>Terjadi kesalahan:</strong>
    <ul>
        @foreach ($errors->all() as $err)
            <li>{{ $err }}</li>
        @endforeach
    </ul>
</div>
@endif

@foreach (['success','info','warning','danger'] as $type)
    @if (session($type))
        <div class="alert alert-{{ $type }}">{{ session($type) }}</div>
    @endif
@endforeach
