<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Page</title>
  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      background-color: #f0f0f0;
    }

    .navbar {
      background-color: #333;
      color: white;
      padding: 15px 20px;
    }
    .navbar h1 {
      margin: 0;
      font-size: 20px;
    }

    .main {
      padding: 20px;
      display: flex;
      gap: 20px;
      justify-content: center;
    }

    .card {
      background: white;
      border-radius: 8px;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
      padding: 20px;
      width: 250px;
    }
    .card h2 {
      margin-top: 0;
      font-size: 18px;
      color: #444;
    }
    .card p {
      color: #666;
      font-size: 14px;
    }
    a {
            display: inline-block;
            margin-top: 10px;
            color: powderblue;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }
        a.logo {
            color: white;
            margin-top: 0px;
        }
        .alert {
        padding: 12px 20px;
        margin: 15px;
        border-radius: 6px;
        font-size: 14px;
        font-weight: bold;
        color: #155724;
        background-color: #d4edda;
        border: 1px solid #c3e6cb;
        animation: fadeOut 3s forwards;
        }
        @keyframes fadeOut {
        0%   {opacity: 1;}
        80%  {opacity: 1;}
        100% {opacity: 0; display: none;}
        }

  </style>
</head>
<body>
  <div class="navbar">
    <h1>Dashboard DokDesKu</h1>
  </div>

  @if (session('success'))
    <div class="alert">
      {{ session('success') }}
    </div>
  @endif

  <div class="main">
    <div class="card">
      <h2>Dokumen</h2>
      <p>Total Dokumen : {{ $dokumen }}</p>
      <a href="{{ url('dokumen') }}">Lihat</a>
    </div>
    <div class="card">
      <h2>Riwayat</h2>
      <p>Total Riwayat : {{ $riwayat }}</p>
      <a href="{{ url('riwayat') }}">Lihat</a>
    </div>
  </div>
</body>
</html>
