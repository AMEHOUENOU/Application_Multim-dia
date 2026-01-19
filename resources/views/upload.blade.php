<form action="{{ route('media.process') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <input type="file" name="media">
    <button type="submit">Traiter</button>
</form>
