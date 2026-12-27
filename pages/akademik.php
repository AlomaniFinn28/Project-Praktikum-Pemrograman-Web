<?php
require '../config/koneksi.php';
cek_login(); // Pastikan hanya admin yang bisa akses

// --- LOGIKA CRUD FAKULTAS ---
// 1. Tambah Fakultas
if (isset($_POST['tambah_fakultas'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama_fakultas']);
    mysqli_query($conn, "INSERT INTO fakultas (nama_fakultas) VALUES ('$nama')");
    header("Location: akademik.php");
}

// 2. Edit Fakultas
if (isset($_POST['edit_fakultas'])) {
    $id   = $_POST['id_fakultas'];
    $nama = mysqli_real_escape_string($conn, $_POST['nama_fakultas']);
    mysqli_query($conn, "UPDATE fakultas SET nama_fakultas='$nama' WHERE id_fakultas='$id'");
    header("Location: akademik.php");
}

// 3. Hapus Fakultas
if (isset($_GET['hapus_fakultas'])) {
    $id = $_GET['hapus_fakultas'];
    mysqli_query($conn, "DELETE FROM fakultas WHERE id_fakultas='$id'");
    header("Location: akademik.php");
}

// --- LOGIKA CRUD PRODI / JURUSAN ---
// 1. Tambah Prodi
if (isset($_POST['tambah_prodi'])) {
    $id_fak  = $_POST['id_fakultas'];
    $nama    = mysqli_real_escape_string($conn, $_POST['nama_prodi']);
    $jenjang = $_POST['jenjang'];
    mysqli_query($conn, "INSERT INTO prodi (id_fakultas, nama_prodi, jenjang) VALUES ('$id_fak', '$nama', '$jenjang')");
    header("Location: akademik.php");
}

// 2. Edit Prodi
if (isset($_POST['edit_prodi'])) {
    $id      = $_POST['id_prodi'];
    $id_fak  = $_POST['id_fakultas'];
    $nama    = mysqli_real_escape_string($conn, $_POST['nama_prodi']);
    $jenjang = $_POST['jenjang'];
    mysqli_query($conn, "UPDATE prodi SET id_fakultas='$id_fak', nama_prodi='$nama', jenjang='$jenjang' WHERE id_prodi='$id'");
    header("Location: akademik.php");
}

// 3. Hapus Prodi
if (isset($_GET['hapus_prodi'])) {
    $id = $_GET['hapus_prodi'];
    mysqli_query($conn, "DELETE FROM prodi WHERE id_prodi='$id'");
    header("Location: akademik.php");
}

// Ambil data jika tombol edit diklik
$data_edit_fak = null;
if (isset($_GET['edit_fak'])) {
    $id = $_GET['edit_fak'];
    $data_edit_fak = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM fakultas WHERE id_fakultas='$id'"));
}

$data_edit_prodi = null;
if (isset($_GET['edit_prodi'])) {
    $id = $_GET['edit_prodi'];
    $data_edit_prodi = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM prodi WHERE id_prodi='$id'"));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Fakultas & Prodi</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

    <div class="navbar">
        <h3>🎓 Sistem Akademik</h3>
        <div>
            <a href="../index.php">Dashboard</a>
            <a href="mahasiswa.php">Data Mahasiswa</a>
            <a href="akademik.php" class="active">Fakultas & Prodi</a>
            <a href="../logout.php" style="background:#ef4444;">Logout</a>
        </div>
    </div>

    <div class="container">
        <div class="grid-2">
            
            <!-- BAGIAN 1: KELOLA FAKULTAS -->
            <div class="card">
                <h3><?= $data_edit_fak ? 'Edit Fakultas' : 'Tambah Fakultas'; ?></h3>
                <form method="POST">
                    <?php if ($data_edit_fak): ?>
                        <input type="hidden" name="id_fakultas" value="<?= $data_edit_fak['id_fakultas']; ?>">
                    <?php endif; ?>
                    
                    <div class="form-group">
                        <label>Nama Fakultas</label>
                        <input type="text" name="nama_fakultas" class="form-control" required 
                               value="<?= $data_edit_fak ? $data_edit_fak['nama_fakultas'] : ''; ?>" 
                               placeholder="Contoh: Fakultas Teknik">
                    </div>
                    
                    <button type="submit" name="<?= $data_edit_fak ? 'edit_fakultas' : 'tambah_fakultas'; ?>" class="btn btn-primary">
                        <?= $data_edit_fak ? 'Simpan Perubahan' : 'Tambah Fakultas'; ?>
                    </button>
                    <?php if ($data_edit_fak): ?>
                        <a href="akademik.php" class="btn btn-secondary">Batal</a>
                    <?php endif; ?>
                </form>

                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Fakultas</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        $q_fak = mysqli_query($conn, "SELECT * FROM fakultas");
                        while ($row = mysqli_fetch_assoc($q_fak)): 
                        ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= $row['nama_fakultas']; ?></td>
                            <td>
                                <a href="?edit_fak=<?= $row['id_fakultas']; ?>" class="btn btn-warning" style="padding:5px 10px;">Edit</a>
                                <a href="?hapus_fakultas=<?= $row['id_fakultas']; ?>" class="btn btn-danger" style="padding:5px 10px;" onclick="return confirm('Yakin hapus fakultas ini? Semua prodi di dalamnya akan ikut terhapus!')">Hapus</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>

            <!-- BAGIAN 2: KELOLA PRODI / JURUSAN -->
            <div class="card">
                <h3><?= $data_edit_prodi ? 'Edit Prodi / Jurusan' : 'Tambah Prodi / Jurusan'; ?></h3>
                <form method="POST">
                    <?php if ($data_edit_prodi): ?>
                        <input type="hidden" name="id_prodi" value="<?= $data_edit_prodi['id_prodi']; ?>">
                    <?php endif; ?>

                    <div class="form-group">
                        <label>Pilih Fakultas</label>
                        <select name="id_fakultas" class="form-control" required>
                            <option value="">-- Pilih Fakultas --</option>
                            <?php 
                            $q_fak2 = mysqli_query($conn, "SELECT * FROM fakultas");
                            while ($f = mysqli_fetch_assoc($q_fak2)): 
                                $selected = ($data_edit_prodi && $data_edit_prodi['id_fakultas'] == $f['id_fakultas']) ? 'selected' : '';
                            ?>
                                <option value="<?= $f['id_fakultas']; ?>" <?= $selected; ?>><?= $f['nama_fakultas']; ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Nama Prodi / Jurusan</label>
                        <input type="text" name="nama_prodi" class="form-control" required 
                               value="<?= $data_edit_prodi ? $data_edit_prodi['nama_prodi'] : ''; ?>" 
                               placeholder="Contoh: Sistem Informasi">
                    </div>

                    <div class="form-group">
                        <label>Jenjang Pendidikan</label>
                        <select name="jenjang" class="form-control" required>
                            <option value="S1" <?= ($data_edit_prodi && $data_edit_prodi['jenjang'] == 'S1') ? 'selected' : ''; ?>>S1 (Sarjana)</option>
                            <option value="S2" <?= ($data_edit_prodi && $data_edit_prodi['jenjang'] == 'S2') ? 'selected' : ''; ?>>S2 (Magister)</option>
                        </select>
                    </div>

                    <button type="submit" name="<?= $data_edit_prodi ? 'edit_prodi' : 'tambah_prodi'; ?>" class="btn btn-primary">
                        <?= $data_edit_prodi ? 'Simpan Perubahan' : 'Tambah Prodi'; ?>
                    </button>
                    <?php if ($data_edit_prodi): ?>
                        <a href="akademik.php" class="btn btn-secondary">Batal</a>
                    <?php endif; ?>
                </form>

                <table>
                    <thead>
                        <tr>
                            <th>Jenjang & Prodi</th>
                            <th>Fakultas</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $q_prodi = mysqli_query($conn, "SELECT prodi.*, fakultas.nama_fakultas FROM prodi JOIN fakultas ON prodi.id_fakultas = fakultas.id_fakultas ORDER BY prodi.jenjang ASC");
                        while ($p = mysqli_fetch_assoc($q_prodi)): 
                        ?>
                        <tr>
                            <td><b>[<?= $p['jenjang']; ?>]</b> <?= $p['nama_prodi']; ?></td>
                            <td><?= $p['nama_fakultas']; ?></td>
                            <td>
                                <a href="?edit_prodi=<?= $p['id_prodi']; ?>" class="btn btn-warning" style="padding:5px 10px;">Edit</a>
                                <a href="?hapus_prodi=<?= $p['id_prodi']; ?>" class="btn btn-danger" style="padding:5px 10px;" onclick="return confirm('Yakin hapus prodi ini?')">Hapus</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>

        </div>
    </div>

</body>
</html>