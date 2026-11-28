<?php
require_once __DIR__ . "/proses.php";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulir Data Mahasiswa</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 600px; margin: 32px auto; padding: 0 16px; }
        .field { margin-bottom: 14px; }
        label { display: block; margin-bottom: 6px; font-weight: bold; }
        input { width: 100%; padding: 8px; box-sizing: border-box; }
        button { padding: 10px 18px; cursor: pointer; }
        .error-box { background: #fdecea; border-left: 4px solid #c62828; padding: 12px; margin-bottom: 20px; }
        .result-box { background: #eef7ee; border-left: 4px solid #2e7d32; padding: 14px; margin-top: 24px; }
    </style>
</head>
<body>
    <h2>Formulir Data Mahasiswa</h2>

    <?php if (!empty($error)): ?>
        <div class="error-box">
            <strong>Terjadi kesalahan:</strong>
            <ul>
                <?php foreach ($error as $pesanError): ?>
                    <li><?= htmlspecialchars($pesanError, ENT_QUOTES, "UTF-8") ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="POST" action="index.php">
        <div class="field">
            <label for="nama">Nama Lengkap</label>
            <input type="text" id="nama" name="nama" value="<?= htmlspecialchars($formInput["nama"], ENT_QUOTES, "UTF-8") ?>">
        </div>

        <div class="field">
            <label for="nim">NIM</label>
            <input type="text" id="nim" name="nim" value="<?= htmlspecialchars($formInput["nim"], ENT_QUOTES, "UTF-8") ?>">
        </div>

        <div class="field">
            <label for="prodi">Program Studi</label>
            <input type="text" id="prodi" name="prodi" value="<?= htmlspecialchars($formInput["prodi"], ENT_QUOTES, "UTF-8") ?>">
        </div>

        <div class="field">
            <label for="semester">Semester (1 - 14)</label>
            <input type="number" id="semester" name="semester" min="1" max="14" value="<?= htmlspecialchars($formInput["semester"], ENT_QUOTES, "UTF-8") ?>">
        </div>

        <div class="field">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?= htmlspecialchars($formInput["email"], ENT_QUOTES, "UTF-8") ?>">
        </div>

        <div style="display: flex; gap: 10px; align-items: center;">
            <button type="submit">Kirim Data</button>
            <button type="button" onclick="this.form.querySelectorAll('input').forEach(i => i.value = '')">Reset Bersih</button>
        </div>
    </form>

    <?php if ($data !== null): ?>
        <div class="result-box">
            <h3>Ringkasan Data Mahasiswa</h3>
            <ul>
                <li><strong>Nama:</strong> <?= htmlspecialchars($data["nama"], ENT_QUOTES, "UTF-8") ?></li>
                <li><strong>NIM:</strong> <?= htmlspecialchars($data["nim"], ENT_QUOTES, "UTF-8") ?></li>
                <li><strong>Program Studi:</strong> <?= htmlspecialchars($data["prodi"], ENT_QUOTES, "UTF-8") ?></li>
                <li><strong>Semester:</strong> <?= htmlspecialchars((string)$data["semester"], ENT_QUOTES, "UTF-8") ?></li>
                <li><strong>Email:</strong> <?= htmlspecialchars($data["email"], ENT_QUOTES, "UTF-8") ?></li>
            </ul>
        </div>
    <?php endif; ?>
</body>
</html>