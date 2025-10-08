<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Text to Speech Laravel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4 bg-light">
    <div class="container">
        <h1 class="mb-4">Conversor de Texto em Áudio 🎙️</h1>

        <form method="POST" action="{{ route('convert.text') }}">
            @csrf
            <div class="mb-3">
                <textarea name="text" class="form-control" rows="4" placeholder="Digite o texto aqui..." required></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Converter</button>
        </form>

        @if(session('audio'))
            <div class="mt-4">
                <h5>Resultado:</h5>
                <audio controls autoplay>
                    <source src="{{ session('audio') }}" type="audio/mpeg">
                    Seu navegador não suporta o elemento de áudio.
                </audio>
            </div>
        @endif
    </div>
</body>
</html>
