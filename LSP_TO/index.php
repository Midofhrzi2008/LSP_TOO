<?php

function readData()
{
    $file = "inventory.json";
    if (!file_exists($file)) {

        file_put_contents($file, json_encode([]));
    }

    $data = file_get_contents($file);

    return json_decode($data, true);
}
function saveData($data)
{
    file_put_contents("inventory.json", json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
}

$errors = [];
if (isset($_POST['tambah'])) {

    $nama = $_POST["nama"];
    $foto = $_POST["foto"];
    $kategori = $_POST["kategori"];
    $jumlah = $_POST["jumlah"];


    if ($nama == "") {
        $errors[] = "Nama perangkat wajib diisi.";
    }

    if ($foto == "") {
        $errors[] = "Link gambar wajib diisi.";
    } elseif (!filter_var($foto, FILTER_VALIDATE_URL)) {
        $errors[] = "format url tidak valid.";
    } else {

        $allowedExtensions = ["jpg"];
        $ext = strtolower(pathinfo(parse_url($foto, PHP_URL_PATH), PATHINFO_EXTENSION));
        if (!in_array($ext, $allowedExtensions)) {
            $errors[] = "URL harus berupa file gambar .jpg.";
        }
    }

    if ($kategori == "") {
        $errors[] = "Kategori wajib dipilih";
    }

    if ($jumlah == "" || !is_numeric($jumlah) || intval($jumlah) < 0) {
        $errors[] = "Jumlah wajib diisi dengan angka positif.";
    }

    if (empty($errors)) {

        $data = readData();

        $data[] = [
            "id" => time(),
            "nama" => $nama,
            "foto" => $foto,
            "kategori" => $kategori,
            "jumlah" => $jumlah
        ];
        saveData($data);
        header("Location: index.php");
        exit();
    }
}

if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $data = readData();

    $data = array_filter($data, function ($item) use ($id) {
        return $item["id"] != $id;
    });
    saveData(array_values($data));
    header("Location: index.php");
    exit;
}
$data = readData();

?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>

    <div class="container py-5">

        <h1 class="mb-4">Lab inventory Barang Manager</h1>

        <div class="card mb-4">
            <div class="card-body">

                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            <?php foreach ($errors as $error): ?>
                                <li><?= $error ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form action="" method="POST">
                    <div class="mb-3">
                        <input type="text" name="nama" class="form-control" placeholder="Nama Barang">
                    </div>

                    <div class=" mb-3">
                        <input type="text" name="foto" class="form-control" placeholder="Link gambar .jpg">
                    </div>

                    <!-- Row untuk kategori dan jumlah berdampingan -->
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <select name="kategori" class="form-select">
                                <option value="">Kategori</option>
                                <option value="alatpratikum">Alat Pratikum</option>
                                <option value="komputer">Komputer</option>
                                <option value="jaringan">Jaringan</option>
                                <option value="elektronik">Elektronik</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <input type="text" name="jumlah" class="form-control" placeholder="Jumlah Barang">
                        </div>
                    </div>

                    <button type="submit" name="tambah" class="mt-4 btn btn-primary w-100">
                        Simpan stok
                    </button>
                </form>

            </div>
        </div>

        <div class="mb-4">
            <button class="btn btn-primary filter-btn" data-filter="semua">Semua</button>
            <button class="btn btn-primary filter-btn" data-filter="alatpratikum">Alat Pratikum</button>
            <button class="btn btn-primary filter-btn" data-filter="komputer">Komputer</button>
            <button class="btn btn-primary filter-btn" data-filter="jaringan">Jaringan</button>
            <button class="btn btn-primary filter-btn" data-filter="elektronik">Elektronik</button>
        </div>

        <div class="row">
            <?php foreach ($data as $item) : ?>
                <div class="col-md-4 mb-4 card-item" data-kategori="<?= $item['kategori'] ?>">

                    <div class="card h-100 shadow-md">
                        <img
                            src="<?= $item["foto"] ?>"
                            style="height: 200px; object-fit: cover;" />

                        <div class="card-body text-center">
                            <h5 class="card-title"><?= $item["nama"] ?></h5>
                            <p class="mb-1"><?= $item["kategori"] ?></p>

                            <p class="mb-1"><?= $item["jumlah"] ?></p>

                            <a href="?hapus=<?= $item['id'] ?>"
                                class="btn btn-sm btn-danger"
                                onclick="return confirm('Apakah Anda yakin ingin menghapus')">
                                Hapus
                            </a>
                        </div>
                    </div>

                </div>
            <?php endforeach; ?>
        </div>
    </div>



    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <script>
        document.querySelectorAll(".filter-btn").forEach((button) => {
            button.addEventListener("click", function() {
                let kategori = this.dataset.filter;

                document.querySelectorAll(".card-item").forEach((card) => {
                    if (kategori === "semua" || card.dataset.kategori === kategori) {
                        card.style.display = "block";
                    } else {
                        card.style.display = "none";
                    }
                });
            });
        });
    </script>
</body>

</html>