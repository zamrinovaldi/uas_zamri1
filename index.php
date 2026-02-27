<?php
require 'header.php';

$msg = '';

// Handle Delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $res = $conn->query("SELECT foto_produk FROM produk WHERE id_produk = $id");
    if ($row = $res->fetch_assoc()) {
        if ($row['foto_produk'] && file_exists('img/' . $row['foto_produk'])) {
            unlink('img/' . $row['foto_produk']);
        }
        $stmt = $conn->prepare("DELETE FROM produk WHERE id_produk = ?");
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
            $_SESSION['msg'] = "<div class='alert alert-success'>Produk berhasil dihapus.</div>";
        } else {
            $_SESSION['msg'] = "<div class='alert alert-danger'>Gagal menghapus produk.</div>";
        }
        header("Location: index.php");
        exit();
    }
}

// Handle Add/Edit
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['save_produk'])) {
    $id_produk = isset($_POST['id_produk']) ? intval($_POST['id_produk']) : 0;
    $nama_produk = trim($_POST['nama_produk']);
    $id_kategori = intval($_POST['id_kategori']);
    $id_merk = intval($_POST['id_merk']);
    $harga = intval($_POST['harga']);
    $stok = intval($_POST['stok']);
    
    $foto_lama = isset($_POST['foto_lama']) ? $_POST['foto_lama'] : '';
    $foto_baru = $_FILES['foto_produk']['name'];
    $tmp_name = $_FILES['foto_produk']['tmp_name'];
    
    if (empty($nama_produk)) {
        $msg = "<div class='alert alert-warning'>Nama produk tidak boleh kosong.</div>";
    } elseif ($harga < 0 || $stok < 0) {
        $msg = "<div class='alert alert-warning'>Harga dan Stok minimal 0.</div>";
    } else {
        $foto_name = $foto_lama;
        $upload_ok = true;
        
        if ($foto_baru != "") {
            $ext = strtolower(pathinfo($foto_baru, PATHINFO_EXTENSION));
            if ($ext != 'jpg' && $ext != 'png' && $ext != 'jpeg') {
                $msg = "<div class='alert alert-danger'>Format file harus JPG atau PNG.</div>";
                $upload_ok = false;
            } else {
                $foto_name = time() . '_' . preg_replace("/[^a-zA-Z0-9.]/", "", basename($foto_baru));
                move_uploaded_file($tmp_name, 'img/' . $foto_name);
                
                if ($id_produk > 0 && $foto_lama != "" && file_exists('img/' . $foto_lama)) {
                    unlink('img/' . $foto_lama);
                }
            }
        } else if ($id_produk == 0) {
             $msg = "<div class='alert alert-danger'>Gambar produk wajib diupload.</div>";
             $upload_ok = false;
        }

        if ($upload_ok) {
            if ($id_produk > 0) {
                // Update
                $stmt = $conn->prepare("UPDATE produk SET id_kategori=?, id_merk=?, nama_produk=?, harga=?, stok=?, foto_produk=? WHERE id_produk=?");
                $stmt->bind_param("iisiisi", $id_kategori, $id_merk, $nama_produk, $harga, $stok, $foto_name, $id_produk);
                $stmt->execute();
                $_SESSION['msg'] = "<div class='alert alert-success'>Data produk berhasil diperbarui.</div>";
            } else {
                // Insert
                $stmt = $conn->prepare("INSERT INTO produk (id_kategori, id_merk, nama_produk, harga, stok, foto_produk) VALUES (?, ?, ?, ?, ?, ?)");
                $stmt->bind_param("iisiis", $id_kategori, $id_merk, $nama_produk, $harga, $stok, $foto_name);
                $stmt->execute();
                $_SESSION['msg'] = "<div class='alert alert-success'>Data produk berhasil ditambahkan.</div>";
            }
            header("Location: index.php");
            exit();
        }
    }
}

// Show session message if exists
if (isset($_SESSION['msg'])) {
    $msg = $_SESSION['msg'];
    unset($_SESSION['msg']);
}

// Get Data for Select
$kategories = $conn->query("SELECT * FROM kategori ORDER BY nama_kategori ASC");
$merks = $conn->query("SELECT * FROM merk ORDER BY nama_merk ASC");

// Form logic simple route for edit
$edit_mode = false;
$p_data = null;
if (isset($_GET['edit'])) {
    $edit_mode = true;
    $id_edit = intval($_GET['edit']);
    $p_res = $conn->query("SELECT * FROM produk WHERE id_produk = $id_edit");
    if($p_res->num_rows > 0) {
        $p_data = $p_res->fetch_assoc();
    } else {
        $edit_mode = false;
    }
}
$add_mode = isset($_GET['add']) || $edit_mode;
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4><i class="fas fa-boxes"></i> Data Produk</h4>
    <?php if (!$add_mode): ?>
    <a href="index.php?add=1" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah Produk</a>
    <?php else: ?>
    <a href="index.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Kembali</a>
    <?php endif; ?>
</div>

<?= $msg ?>

<?php if ($add_mode): ?>
<div class="card shadow-sm">
    <div class="card-header bg-primary text-white">
        <i class="fas <?= $edit_mode ? 'fa-edit' : 'fa-plus' ?>"></i> <?= $edit_mode ? 'Edit Produk' : 'Tambah Produk' ?>
    </div>
    <div class="card-body">
        <form action="index.php<?= $edit_mode ? '?edit='.$id_edit : '?add=1' ?>" method="POST" enctype="multipart/form-data">
            <?php if ($edit_mode): ?>
                <input type="hidden" name="id_produk" value="<?= $p_data['id_produk'] ?>">
                <input type="hidden" name="foto_lama" value="<?= $p_data['foto_produk'] ?>">
            <?php endif; ?>
            
            <div class="row">
                <div class="col-md-12 mb-3">
                    <label class="form-label fw-bold">Nama Produk <span class="text-danger">*</span></label>
                    <input type="text" name="nama_produk" class="form-control" value="<?= $edit_mode ? htmlspecialchars($p_data['nama_produk']) : '' ?>" required>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Kategori <span class="text-danger">*</span></label>
                    <select name="id_kategori" class="form-select" required>
                        <option value="">-- Pilih Kategori --</option>
                        <?php foreach ($kategories as $k) { ?>
                            <option value="<?= $k['id_kategori'] ?>" <?= ($edit_mode && $p_data['id_kategori'] == $k['id_kategori']) ? 'selected' : '' ?>><?= htmlspecialchars($k['nama_kategori']) ?></option>
                        <?php } ?>
                    </select>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Merk <span class="text-danger">*</span></label>
                    <select name="id_merk" class="form-select" required>
                        <option value="">-- Pilih Merk --</option>
                        <?php foreach ($merks as $m) { ?>
                            <option value="<?= $m['id_merk'] ?>" <?= ($edit_mode && $p_data['id_merk'] == $m['id_merk']) ? 'selected' : '' ?>><?= htmlspecialchars($m['nama_merk']) ?></option>
                        <?php } ?>
                    </select>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Harga (Rp) <span class="text-danger">*</span></label>
                    <input type="number" name="harga" class="form-control" min="0" value="<?= $edit_mode ? $p_data['harga'] : '0' ?>" required>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Stok <span class="text-danger">*</span></label>
                    <input type="number" name="stok" class="form-control" min="0" value="<?= $edit_mode ? $p_data['stok'] : '0' ?>" required>
                </div>
                
                <div class="col-md-12 mb-3">
                    <label class="form-label fw-bold">Foto Produk <?= !$edit_mode ? '<span class="text-danger">*</span>' : '(Abaikan jika tidak ingin mengubah foto)' ?></label>
                    <input type="file" name="foto_produk" class="form-control" accept=".jpg,.jpeg,.png" <?= !$edit_mode ? 'required' : '' ?>>
                    <div class="form-text">Format yang diizinkan hanya JPG atau PNG.</div>
                    <?php if ($edit_mode && $p_data['foto_produk']): ?>
                        <div class="mt-2 text-center text-md-start">
                            <p class="mb-1 text-muted small">Foto Saat Ini:</p>
                            <img src="img/<?= $p_data['foto_produk'] ?>" class="img-thumbnail" style="max-height: 150px" alt="Current image">
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <hr>
            <div class="d-flex gap-2">
                <button type="submit" name="save_produk" class="btn btn-success"><i class="fas fa-save"></i> Simpan Data</button>
                <a href="index.php" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
<?php else: ?>

<div class="card shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover align-middle">
                <thead class="table-dark">
                    <tr class="text-center">
                        <th width="5%">No</th>
                        <th width="10%">Foto</th>
                        <th>Nama Produk</th>
                        <th>Kategori</th>
                        <th>Merk</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th width="12%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // DOUBLE JOIN QUERY !! REQUIRED !!
                    $sql = "SELECT p.*, k.nama_kategori, m.nama_merk 
                            FROM produk p 
                            INNER JOIN kategori k ON p.id_kategori = k.id_kategori
                            INNER JOIN merk m ON p.id_merk = m.id_merk
                            ORDER BY p.id_produk DESC";
                    $result = $conn->query($sql);
                    $no = 1;
                    if ($result->num_rows > 0):
                        while ($row = $result->fetch_assoc()):
                    ?>
                    <tr>
                        <td class="text-center"><?= $no++ ?></td>
                        <td class="text-center">
                            <?php if ($row['foto_produk'] && file_exists("img/" . $row['foto_produk'])) { ?>
                                <img src="img/<?= $row['foto_produk'] ?>" class="table-image border" alt="Foto">
                            <?php } else { ?>
                                <span class="badge bg-secondary">No Image</span>
                            <?php } ?>
                        </td>
                        <td><strong><?= htmlspecialchars($row['nama_produk']) ?></strong></td>
                        <td><span class="badge bg-info text-dark"><?= htmlspecialchars($row['nama_kategori']) ?></span></td>
                        <td><span class="badge bg-warning text-dark"><?= htmlspecialchars($row['nama_merk']) ?></span></td>
                        <td class="text-end">Rp <?= number_format($row['harga'], 0, ',', '.') ?></td>
                        <td class="text-center"><?= $row['stok'] ?></td>
                        <td class="text-center">
                            <a href="index.php?edit=<?= $row['id_produk'] ?>" class="btn btn-sm btn-warning mb-1"><i class="fas fa-edit"></i></a>
                            <a href="index.php?delete=<?= $row['id_produk'] ?>" class="btn btn-sm btn-danger mb-1" onclick="return confirm('Yakin hapus produk ini?');"><i class="fas fa-trash"></i></a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                    <?php else: ?>
                    <tr>
                        <td colspan="8" class="text-center py-4">Belum ada data produk. Silakan tambahkan!</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php endif; ?>

<?php require 'footer.php'; ?>
