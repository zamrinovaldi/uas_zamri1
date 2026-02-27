<?php
require 'header.php';

// Handle Delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    // Check if merk is used by produk
    $check = $conn->query("SELECT id_produk FROM produk WHERE id_merk = $id LIMIT 1");
    if ($check->num_rows > 0) {
        $msg = "<div class='alert alert-danger'>Merk tidak bisa dihapus karena sedang digunakan oleh produk.</div>";
    } else {
        $stmt = $conn->prepare("DELETE FROM merk WHERE id_merk = ?");
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
            $msg = "<div class='alert alert-success'>Merk berhasil dihapus.</div>";
        } else {
            $msg = "<div class='alert alert-danger'>Gagal menghapus merk.</div>";
        }
        $stmt->close();
    }
}

// Handle Add/Edit
$edit_mode = false;
$nama_merk = '';
$id_merk = '';

if (isset($_GET['edit'])) {
    $edit_mode = true;
    $id_merk = intval($_GET['edit']);
    $res = $conn->query("SELECT nama_merk FROM merk WHERE id_merk = $id_merk");
    if ($row = $res->fetch_assoc()) {
        $nama_merk = $row['nama_merk'];
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['save_merk'])) {
    $nama = trim($_POST['nama_merk']);
    $id = isset($_POST['id_merk']) ? intval($_POST['id_merk']) : 0;
    
    if (empty($nama)) {
         $msg = "<div class='alert alert-warning'>Nama merk tidak boleh kosong.</div>";
    } else {
        if ($id > 0) {
            // Update
            $stmt = $conn->prepare("UPDATE merk SET nama_merk = ? WHERE id_merk = ?");
            $stmt->bind_param("si", $nama, $id);
            $stmt->execute();
            $msg = "<div class='alert alert-success'>Merk diperbarui.</div>";
        } else {
            // Insert
            $stmt = $conn->prepare("INSERT INTO merk (nama_merk) VALUES (?)");
            $stmt->bind_param("s", $nama);
            $stmt->execute();
            $msg = "<div class='alert alert-success'>Merk ditambahkan.</div>";
        }
        $stmt->close();
        $edit_mode = false;
        $nama_merk = '';
    }
}
?>

<div class="row">
    <div class="col-md-4">
        <div class="card mb-4">
            <div class="card-header bg-secondary text-white">
                <i class="fas fa-tags"></i> <?= $edit_mode ? 'Edit Merk' : 'Tambah Merk' ?>
            </div>
            <div class="card-body">
                <?= isset($msg) ? $msg : '' ?>
                <form method="POST" action="merk.php">
                    <?php if ($edit_mode): ?>
                        <input type="hidden" name="id_merk" value="<?= $id_merk ?>">
                    <?php endif; ?>
                    <div class="mb-3">
                        <label class="form-label">Nama Merk</label>
                        <input type="text" name="nama_merk" class="form-control" value="<?= htmlspecialchars($nama_merk) ?>" required>
                    </div>
                    <button type="submit" name="save_merk" class="btn btn-primary w-100">
                        <i class="fas fa-save"></i> <?= $edit_mode ? 'Update' : 'Simpan' ?>
                    </button>
                    <?php if ($edit_mode): ?>
                        <a href="merk.php" class="btn btn-secondary w-100 mt-2">Batal</a>
                    <?php endif; ?>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <i class="fas fa-table"></i> Data Merk
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover table-bordered">
                        <thead class="table-dark">
                            <tr>
                                <th width="5%">No</th>
                                <th>Nama Merk</th>
                                <th width="20%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $result = $conn->query("SELECT * FROM merk ORDER BY id_merk DESC");
                            $no = 1;
                            while ($row = $result->fetch_assoc()):
                            ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= htmlspecialchars($row['nama_merk']) ?></td>
                                <td>
                                    <a href="merk.php?edit=<?= $row['id_merk'] ?>" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i> Edit</a>
                                    <a href="merk.php?delete=<?= $row['id_merk'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus merk ini?');"><i class="fas fa-trash"></i> Hapus</a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                            <?php if ($result->num_rows == 0): ?>
                            <tr><td colspan="3" class="text-center">Belum ada data merk.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require 'footer.php'; ?>
