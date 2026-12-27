<?php
require '../config/koneksi.php';
cek_login();

// --- FUNGSI BANTUAN UPLOAD FOTO ---
function upload_foto() {
    $nama_file   = $_FILES['foto']['name'];
    $ukuran_file = $_FILES['foto']['size'];
    $tmp_name    = $_FILES['foto']['tmp_name'];

    // Jika user tidak mengupload foto, kembalikan false
    if ($_FILES['foto']['error'] === 4) {
        return false;
    }

    // Validasi ekstensi gambar
    $ekstensi_valid = ['jpg', 'jpeg', 'png'];
    $ekstensi_file  = strtolower(pathinfo($nama_file, PATHINFO_EXTENSION));
    if (!in_array($ekstensi_file, $ekstensi_valid)) {
        echo "<script>alert('Format foto harus JPG, JPEG, atau PNG!');</script>";
        return false;
    }

    // Generate nama file baru yang unik agar tidak bentrok
    $nama_baru = uniqid() . '.' . $ekstensi_file;
    move_uploaded_file($tmp_name, '../assets/uploads/' . $nama_baru);
    return $nama_baru;
}

// --- 1. TAMBAH DATA MAHASISWA ---
if (isset($_POST['simpan_mhs'])) {
    $nim       = mysqli_real_escape_string($conn, $_POST['nim']);
    $nama      = mysqli_real_escape_string($conn, $_POST['nama_lengkap']);
    $tgl_lahir = $_POST['tgl_lahir'];
    $alamat    = mysqli_real_escape_string($conn, $_POST['alamat']);
    $id_prodi  = $_POST['id_prodi'];

    // Proses upload foto
    $foto = upload_foto();
    if (!$foto) {
        $foto = 'default.png'; // Jika tidak upload, pakai nama default
    }

    $query = "INSERT INTO mahasiswa (nim, nama_lengkap, tgl_lahir, alamat, foto, id_prodi) 
              VALUES ('$nim', '$nama', '$tgl_lahir', '$alamat', '$foto', '$id_prodi')";
    
    if (mysqli_query($conn, $query)) {
        header("Location: mahasiswa.php");
    } else {
        echo "<script>alert('Gagal menambah data! Pastikan NIM tidak duplikat.');</script>";
    }
}

// --- 2. EDIT DATA MAHASISWA ---
if (isset($_POST['update_mhs'])) {
    $id_mhs    = $_POST['id_mhs'];
    $nim       = mysqli_real_escape_string($conn, $_POST['nim']);
    $nama      = mysqli_real_escape_string($conn, $_POST['nama_lengkap']);
    $tgl_lahir = $_POST['tgl_lahir'];
    $alamat    = mysqli_real_escape_string($conn, $_POST['alamat']);
    $id_prodi  = $_POST['id_prodi'];
    $foto_lama = $_POST['foto_lama'];

    // Cek apakah user mengupload foto baru
    $foto_baru = upload_foto();
    if ($foto_baru) {
        $foto = $foto_baru;
        // Hapus foto lama di folder jika bukan default
        if ($foto_lama != 'default.png' && file_exists('../assets/uploads/' . $foto_lama)) {
            unlink('../assets/uploads/' . $foto_lama);
        }
    } else {
        $foto = $foto_lama; // Tetap pakai foto lama
    }

    $query = "UPDATE mahasiswa SET nim='$nim', nama_lengkap='$nama', tgl_lahir='$tgl_lahir', 
              alamat='$alamat', foto='$foto', id_prodi='$id_prodi' WHERE id_mhs='$id_mhs'";
    mysqli_query($conn, $query);
    header("Location: mahasiswa.php");
}

// --- 3. HAPUS DATA MAHASISWA ---
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    // Ambil nama file foto untuk dihapus dari folder
    $data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT foto FROM mahasiswa WHERE id_mhs='$id'"));
    if ($data['foto'] != 'default.png' && file_exists('../assets/uploads/' . $data['foto'])) {
        unlink('../assets/uploads/' . $data['foto']);
    }

    mysqli_query($conn, "DELETE FROM mahasiswa WHERE id_mhs='$id'");
    header("Location: mahasiswa.php");
}

// --- AMBIL DATA UNTUK FORM EDIT JIKA DIKLIK ---
$edit_mhs = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $edit_mhs = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM mahasiswa WHERE id_mhs='$id'"));
}

// --- LOGIKA FILTER PRODI & PENCARIAN (SEARCH) ---
$filter_prodi = isset($_GET['filter_prodi']) ? $_GET['filter_prodi'] : '';
$keyword      = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';

// Query dasar menggabungkan tabel mahasiswa, prodi, dan fakultas
$sql_mhs = "SELECT mahasiswa.*, prodi.nama_prodi, prodi.jenjang, fakultas.nama_fakultas 
            FROM mahasiswa 
            JOIN prodi ON mahasiswa.id_prodi = prodi.id_prodi 
            JOIN fakultas ON prodi.id_fakultas = fakultas.id_fakultas 
            WHERE 1=1";

// Tambahkan kondisi jika filter prodi dipilih
if ($filter_prodi != '') {
    $sql_mhs .= " AND mahasiswa.id_prodi = '$filter_prodi'";
}

// Tambahkan kondisi jika kolom pencarian diisi (cari berdasarkan NIM atau Nama)
if ($keyword != '') {
    $sql_mhs .= " AND (mahasiswa.nim LIKE '%$keyword%' OR mahasiswa.nama_lengkap LIKE '%$keyword%')";
}

$sql_mhs .= " ORDER BY mahasiswa.id_mhs DESC";
$result_mhs = mysqli_query($conn, $sql_mhs);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Mahasiswa - Sistem Akademik</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

    <div class="navbar">
        <h3>🎓 Sistem Akademik</h3>
        <div>
            <a href="../index.php">Dashboard</a>
            <a href="mahasiswa.php" class="active">Data Mahasiswa</a>
            <a href="akademik.php">Fakultas & Prodi</a>
            <a href="../logout.php" style="background:#ef4444;">Logout</a>
        </div>
    </div>

    <div class="container">
        
        <!-- FORM TAMBAH / EDIT MAHASISWA -->
        <div class="card">
            <h3><?= $edit_mhs ? '✏️ Edit Data Mahasiswa' : '➕ Tambah Mahasiswa Baru'; ?></h3>
            <!-- enctype="multipart/form-data" wajib ada untuk upload file/foto -->
            <form method="POST" enctype="multipart/form-data">
                <?php if ($edit_mhs): ?>
                    <input type="hidden" name="id_mhs" value="<?= $edit_mhs['id_mhs']; ?>">
                    <input type="hidden" name="foto_lama" value="<?= $edit_mhs['foto']; ?>">
                <?php endif; ?>

                <div class="grid-2">
                    <div class="form-group">
                        <label>NIM (Nomor Induk Mahasiswa)</label>
                        <input type="text" name="nim" class="form-control" required 
                               value="<?= $edit_mhs ? $edit_mhs['nim'] : ''; ?>" placeholder="Contoh: 202601001">
                    </div>

                    <div class="form-group">
                        <label>Nama Lengkap</label>
                        <input type="text" name="nama_lengkap" class="form-control" required 
                               value="<?= $edit_mhs ? $edit_mhs['nama_lengkap'] : ''; ?>" placeholder="Masukkan nama lengkap">
                    </div>

                    <div class="form-group">
                        <label>Tanggal Lahir</label>
                        <input type="date" name="tgl_lahir" class="form-control" required 
                               value="<?= $edit_mhs ? $edit_mhs['tgl_lahir'] : ''; ?>">
                    </div>

                    <div class="form-group">
                        <label>Fakultas & Program Studi (S1/S2)</label>
                        <select name="id_prodi" class="form-control" required>
                            <option value="">-- Pilih Fakultas & Jurusan --</option>
                            <?php 
                            // Mengambil daftar prodi beserta nama fakultasnya agar admin mudah memilih
                            $q_list_prodi = mysqli_query($conn, "SELECT prodi.*, fakultas.nama_fakultas FROM prodi JOIN fakultas ON prodi.id_fakultas = fakultas.id_fakultas ORDER BY fakultas.nama_fakultas ASC");
                            while ($pr = mysqli_fetch_assoc($q_list_prodi)): 
                                $sel = ($edit_mhs && $edit_mhs['id_prodi'] == $pr['id_prodi']) ? 'selected' : '';
                            ?>
                                <option value="<?= $pr['id_prodi']; ?>" <?= $sel; ?>>
                                    <?= $pr['nama_fakultas']; ?> - [<?= $pr['jenjang']; ?>] <?= $pr['nama_prodi']; ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label>Alamat Lengkap</label>
                    <textarea name="alamat" class="form-control" rows="2" required placeholder="Masukkan alamat domisili"><?= $edit_mhs ? $edit_mhs['alamat'] : ''; ?></textarea>
                </div>

                <div class="form-group">
                    <label>Foto Mahasiswa (JPG/PNG) <?= $edit_mhs ? '<small>(Biarkan kosong jika tidak ingin mengganti foto)</small>' : ''; ?></label>
                    <input type="file" name="foto" class="form-control" accept=".jpg,.jpeg,.png">
                </div>

                <button type="submit" name="<?= $edit_mhs ? 'update_mhs' : 'simpan_mhs'; ?>" class="btn btn-primary">
                    <?= $edit_mhs ? 'Update Data Mahasiswa' : 'Simpan Data Mahasiswa'; ?>
                </button>
                <?php if ($edit_mhs): ?>
                    <a href="mahasiswa.php" class="btn btn-secondary">Batal Edit</a>
                <?php endif; ?>
            </form>
        </div>

        <!-- TABEL DATA MAHASISWA + FILTER & SEARCH -->
        <div class="card">
            <h3>📋 Daftar Mahasiswa</h3>

            <!-- Form Filter & Pencarian -->
            <form method="GET" class="filter-bar">
                <input type="text" name="search" class="form-control" style="width: 250px;" 
                       placeholder="Cari NIM atau Nama..." value="<?= htmlspecialchars($keyword); ?>">
                
                <select name="filter_prodi" class="form-control" style="width: 280px;">
                    <option value="">-- Semua Program Studi --</option>
                    <?php 
                    $q_filter = mysqli_query($conn, "SELECT * FROM prodi ORDER BY jenjang ASC, nama_prodi ASC");
                    while ($fp = mysqli_fetch_assoc($q_filter)): 
                        $sel_f = ($filter_prodi == $fp['id_prodi']) ? 'selected' : '';
                    ?>
                        <option value="<?= $fp['id_prodi']; ?>" <?= $sel_f; ?>>
                            [<?= $fp['jenjang']; ?>] <?= $fp['nama_prodi']; ?>
                        </option>
                    <?php endwhile; ?>
                </select>

                <button type="submit" class="btn btn-primary">Filter / Cari</button>
                <a href="mahasiswa.php" class="btn btn-secondary">Reset</a>
            </form>

            <!-- Tabel Data -->
            <div style="overflow-x:auto;">
                <table>
                    <thead>
                        <tr>
                            <th>Foto</th>
                            <th>NIM</th>
                            <th>Nama Lengkap</th>
                            <th>Tgl Lahir</th>
                            <th>Fakultas & Prodi</th>
                            <th>Alamat</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($result_mhs) > 0): ?>
                            <?php while ($mhs = mysqli_fetch_assoc($result_mhs)): ?>
                            <tr>
                                <td>
                                    <!-- Jika foto ada di folder uploads tampilkan, jika tidak pakai gambar placeholder -->
                                    <?php 
                                    $path_foto = "../assets/uploads/" . $mhs['foto'];
                                    $tampil_foto = (file_exists($path_foto) && $mhs['foto'] != 'default.png') 
                                                   ? $path_foto 
                                                   : "https://ui-avatars.com/api/?name=" . urlencode($mhs['nama_lengkap']) . "&background=dbeafe&color=1e3a8a";
                                    ?>
                                    <img src="<?= $tampil_foto; ?>" alt="Foto" class="foto-mhs">
                                </td>
                                <td><b><?= $mhs['nim']; ?></b></td>
                                <td><?= $mhs['nama_lengkap']; ?></td>
                                <td><?= date('d-m-Y', strtotime($mhs['tgl_lahir'])); ?></td>
                                <td>
                                    <span style="background:#dbeafe; color:#1e3a8a; padding:3px 8px; border-radius:4px; font-size:12px; font-weight:bold;">
                                        <?= $mhs['jenjang']; ?> - <?= $mhs['nama_prodi']; ?>
                                    </span><br>
                                    <small style="color:#64748b;"><?= $mhs['nama_fakultas']; ?></small>
                                </td>
                                <td><?= $mhs['alamat']; ?></td>
                                <td style="white-space: nowrap;">
                                    <a href="?edit=<?= $mhs['id_mhs']; ?>" class="btn btn-warning" style="padding:6px 12px;">Edit</a>
                                    <a href="?hapus=<?= $mhs['id_mhs']; ?>" class="btn btn-danger" style="padding:6px 12px;" 
                                       onclick="return confirm('Apakah Anda yakin ingin menghapus data mahasiswa <?= $mhs['nama_lengkap']; ?>?')">Hapus</a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" style="text-align:center; padding:20px; color:#64748b;">
                                    Data mahasiswa tidak ditemukan.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>

</body>
</html>