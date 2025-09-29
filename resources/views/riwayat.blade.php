<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Riwayat - DokDesKu</title>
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

    .container {
      padding: 20px;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      background: white;
      border-radius: 8px;
      overflow: hidden;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }
    th, td {
      border: 1px solid #ddd;
      padding: 10px;
      font-size: 14px;
      text-align: left;
    }
    th {
      background: #eee;
      color: #333;
    }
    tr:nth-child(even) {
      background: #fafafa;
    }

    .btn {
      padding: 6px 10px;
      border: none;
      border-radius: 4px;
      font-size: 12px;
      cursor: pointer;
      text-decoration: none;
      color: white;
    }
    .btn-edit { background-color: #4CAF50; }
    .btn-delete { background-color: #f44336; }
    .btn-add {
      background-color: #333;
      margin-bottom: 10px;
      display: inline-block;
    }
  </style>
</head>
<body>
  <div class="navbar">
    <h1>Riwayat Perubahan</h1>
  </div>

  <div class="container">
    <a href="{{ url('create') }}" class="btn btn-add">+ Tambah Riwayat</a>
    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Dokumen ID</th>
          <th>Tanggal</th>
          <th>Uraian Perubahan</th>
          <th>Versi</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        @foreach ($dokdes as $r)
        <tr>
          <td>{{ $r['riwayat_id'] }}</td>
          <td>{{ $r['dokumen_id'] }}</td>
          <td>{{ $r['tanggal'] }}</td>
          <td>{{ $r['uraian_perubahan'] }}</td>
          <td>{{ $r['versi'] }}</td>
          <td>
            <a href="{{ url('update') }}" class="btn btn-edit">Edit</a>
            <a href="{{ url('delete') }}" class="btn btn-delete">Hapus</a>
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</body>
</html>
