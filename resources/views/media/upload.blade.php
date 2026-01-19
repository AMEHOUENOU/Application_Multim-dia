<!DOCTYPE html>
<html>
<head>
    <title>Upload Vidéo</title>
</head>
<body>
    <h1>Uploader une vidéo</h1>

    @if(session('success'))
        <p style="color: green">{{ session('success') }}</p>
    @endif


    @if(session('video_link'))
    <p><a href="{{ session('video_link') }}" target="_blank">Voir la vidéo convertie</a></p>
    @endif


    <form action="{{ route('media.process') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <input type="file" name="video" required>
        <button type="submit">Convertir</button>
    </form>
</body>
</html>
