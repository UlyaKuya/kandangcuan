<!DOCTYPE html>
<html>

<head>
    <title>Peternakan Ayam Kampung</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-success">
    <div class="container">
        <a class="navbar-brand" href="/">Kendedesfarm.id</a>

        <ul class="navbar-nav ms-auto">
            <li class="nav-item">
                <a class="nav-link" href="/">Home</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="/edukasi">Edukasi</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="/tentang">Tentang</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="/kontak">Kontak</a>
            </li>
        </ul>
    </div>
</nav>
 


    <div class="container mt-4">
        @yield('content')
    </div>
</body>

</html>