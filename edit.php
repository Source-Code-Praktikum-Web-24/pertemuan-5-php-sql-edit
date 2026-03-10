<?php
require 'koneksi.php';

// Kalau ga ada ID di URL, redirect ke index.php (halaman utama)
if (!isset($_GET['id'])) {
    header('Location: index.php');
    exit;
}

$id = (int) $_GET['id'];

// Saat form disubmit, update data lalu kembali ke halaman utama.
if (isset($_POST['submit'])) {
    $judul = $_POST['judul_film'];
    $nilai = (int) $_POST['nilai'];
    $ulasan = $_POST['ulasan'];

    $updateSql = "UPDATE ulasan_film SET judul_film = ?, nilai = ?, ulasan = ? WHERE id = ?";
    $updateStmt = $conn->prepare($updateSql);
    $updateStmt->bind_param("sisi", $judul, $nilai, $ulasan, $id);
    $updateStmt->execute();

    header('Location: index.php');
    exit;
}

// Ambil data film berdasarkan ID.
$sql = "SELECT id, judul_film, nilai, ulasan FROM ulasan_film WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
} else {
    header('Location: index.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Edit Review</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="style.css">
</head>

<body class="bg-body-secondary min-vh-100 d-flex justify-content-center align-items-center">

    <div class="container py-5">
        <div class="col-md-6 mx-auto">

            <div class="card shadow-sm">
                <div class="card-body">
                    <h3 class="mb-4">Edit your review</h3>

                    <form method="POST">

                        <div class="mb-3">
                            <label class="form-label">Title</label>
                            <input type="text" name="judul_film" class="form-control" value="<?= htmlspecialchars($row['judul_film']) ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Rating</label>
                            <select name="nilai" class="form-select" required>
                                <option value="1" <?= $row['nilai'] == 1 ? 'selected' : '' ?>>1</option>
                                <option value="2" <?= $row['nilai'] == 2 ? 'selected' : '' ?>>2</option>
                                <option value="3" <?= $row['nilai'] == 3 ? 'selected' : '' ?>>3</option>
                                <option value="4" <?= $row['nilai'] == 4 ? 'selected' : '' ?>>4</option>
                                <option value="5" <?= $row['nilai'] == 5 ? 'selected' : '' ?>>5</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Review</label>
                            <textarea name="ulasan" class="form-control" rows="4" required><?= htmlspecialchars($row['ulasan']) ?></textarea>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="index.php" class="btn btn-secondary">Back</a>
                            <button type="submit" name="submit" class="btn btn-primary">
                                Save Changes
                            </button>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>

</body>

</html>