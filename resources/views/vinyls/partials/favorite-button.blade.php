<form action="{{ route('vinyls.favorites', $vinyl) }}" method="POST">
    @csrf
    <button type="submit">HEART</button>
</form>
