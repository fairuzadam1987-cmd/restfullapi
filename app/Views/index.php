<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>REST API Mahasiswa</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f8;
            padding: 40px
        }

        .card {
            background: #fff;
            padding: 25px;
            border-radius: 8px;
            max-width: 1100px;
            margin: auto;
            box-shadow: 0 4px 10px rgba(0, 0, 0, .1)
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 14px
        }

        th,
        td {
            border-bottom: 1px solid #ddd;
            padding: 10px;
            text-align: left;
            vertical-align: top
        }

        th {
            background: #f1f1f1
        }

        a {
            color: #0d6efd;
            text-decoration: none;
            font-weight: 700
        }

        code {
            background: #eee;
            padding: 3px 6px;
            border-radius: 4px
        }
    </style>
</head>

<body>
    <div class="card">
        <h1>REST API Profil Mahasiswa</h1>
        <p>Aplikasi sederhana menggunakan <b>CodeIgniter 4</b> dan <b>Database MySQL</b>.</p>

        <p>
            🔗 <a href="<?= base_url('mahasiswa') ?>" target="_blank">Lihat Data Mahasiswa (JSON)</a>
        </p>

        <h3>Endpoint</h3>
        <ul>
            <li>GET semua data → <code>/mahasiswa</code></li>
            <li>GET detail → <code>/mahasiswa/{id}</code></li>
            <li>POST tambah → <code>/mahasiswa</code></li>
            <li>PUT update → <code>/mahasiswa/{id}</code></li>
            <li>DELETE → <code>/mahasiswa/{id}</code></li>
        </ul>

        <h3>Data Mahasiswa (Database)</h3>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama</th>
                    <th>NIM</th>
                    <th>Prodi</th>
                    <th>Kampus</th>
                    <th>Angkatan</th>
                    <th>Email</th>
                    <th>No HP</th>
                    <th>Alamat</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($mahasiswa)): ?>
                    <tr>
                        <td colspan="9">Data belum ada.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($mahasiswa as $m): ?>
                        <tr>
                            <td><?= esc($m['id']) ?></td>
                            <td><?= esc($m['nama']) ?></td>
                            <td><?= esc($m['nim']) ?></td>
                            <td><?= esc($m['prodi']) ?></td>
                            <td><?= esc($m['kampus']) ?></td>
                            <td><?= esc($m['angkatan']) ?></td>
                            <td><?= esc($m['email'] ?? '-') ?></td>
                            <td><?= esc($m['no_hp'] ?? '-') ?></td>
                            <td><?= esc($m['alamat'] ?? '-') ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>

</html>