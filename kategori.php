<?php
require 'header.php';

// Handle Delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    // Check if kategori is used by produk (due to RESTRICT it won't delete anyway if used, but let's handle it gracefully)
    $check = $conn->query("SELECT id_produk FROM produk WHERE id_kategori = $id LIMIT 1");
    if ($check->num_rows > 0) {
        $msg = "<div class='alert alert-danger'>Kategori tidak bisa dihapus karena sedang digunakan oleh produk.</div>";
    } else {
        $stmt = $conn->prepare("DELETE FROM kategori WHERE id_kategori = ?");
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
            $msg = "<div class='alert alert-success'>Kategori berhasil dihapus.</div>";
        } else {
            $msg = "<div class='alert alert-danger'>Gagal menghapus kategori.</div>";
        }
        $stmt->close();
    }
}

// Handle Add/Edit
$edit_mode = false;
$nama_kategori = '';
$id_kategori = '';

if (isset($_GET['edit'])) {
    $edit_mode = true;
    $id_kategori = intval($_GET['edit']);
    $res = $conn->query("SELECT nama_kategori FROM kategori WHERE id_kategori = $id_kategori");
    if ($row = $res->fetch_assoc()) {
        $nama_kategori = $row['nama_kategori'];
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['save_kategori'])) {
    $nama = trim($_POST['nama_kategori']);
    $id = isset($_POST['id_kategori']) ? intval($_POST['id_kategori']) : 0;
    
    if (empty($nama)) {
         $msg = "<div class='alert alert-warning'>Nama kategori tidak boleh kosong.</div>";
    } else {
        if ($id > 0) {
            // Update
            $stmt = $conn->prepare("UPDATE kategori SET nama_kategori = ? WHERE id_kategori = ?");
            $stmt->bind_param("si", $nama, $id);
            $stmt->execute();
            $msg = "<div class='alert alert-success'>Kategori diperbarui.</div>";
        } else {
            // Insert
            $stmt = $conn->prepare("INSERT INTO kategori (nama_kategori) VALUES (?)");
            $stmt->bind_param("s", $nama);
            $stmt->execute();
            $msg = "<div class='alert alert-success'>Kategori ditambahkan.</div>";
        }
        $stmt->close();
        $edit_mode = false;
        $nama_kategori = '';
    }
}
?>

<div class="row">
    <div class="col-md-4">
        <div class="card mb-4">
            <div class="card-header bg-secondary text-white">
                <i class="fas fa-list"></i> <?= $edit_mode ? 'Edit Kategori' : 'Tambah Kategori' ?>
            </div>
            <div class="card-body">
                <?= isset($msg) ? $msg : '' ?>
                <form method="POST" action="kategori.php">
                    <?php if ($edit_mode): ?>
                        <input type="hidden" name="id_kategori" value="<?= $id_kategori ?>">
                    <?php endif; ?>
                    <div class="mb-3">
                        <label class="form-label">Nama Kategori</label>
                        <input type="text" name="nama_kategori" class="form-control" value="<?= htmlspecialchars($nama_kategori) ?>" required>
                    </div>
                    <button type="submit" name="save_kategori" class="btn btn-primary w-100">
                        <i class="fas fa-save"></i> <?= $edit_mode ? 'Update' : 'Simpan' ?>
                    </button>
                    <?php if ($edit_mode): ?>
                        <a href="kategori.php" class="btn btn-secondary w-100 mt-2">Batal</a>
                    <?php endif; ?>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <i class="fas fa-table"></i> Data Kategori
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover table-bordered">
                        <thead class="table-dark">
                            <tr>
                                <th width="5%">No</th>
                                <th>Nama Kategori</th>
                                <th width="20%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $result = $conn->query("SELECT * FROM kategori ORDER BY id_kategori DESC");
                            $no = 1;
                            while ($row = $result->fetch_assoc()):
                            ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= htmlspecialchars($row['nama_kategori']) ?></td>
                                <td>
                                    <a href="kategori.php?edit=<?= $row['id_kategori'] ?>" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i> Edit</a>
                                    <a href="kategori.php?delete=<?= $row['id_kategori'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus kategori ini?');"><i class="fas fa-trash"></i> Hapus</a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                            <?php if ($result->num_rows == 0): ?>
                            <tr><td colspan="3" class="text-center">Belum ada data kategori.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require 'footer.php'; ?>
