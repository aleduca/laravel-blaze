<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Blaze</title>
  @vite(['resources/css/app.css'])
</head>
<body class="bg-gray-100 text-gray-900 font-sans">

  <div class="container mx-auto py-12">
    @yield('content')
  </div>

</body>
</html>
