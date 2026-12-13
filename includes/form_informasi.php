<?php
// Formulir bersama untuk tambah & edit. Variabel: $data, $errors, $judulTombol
?>
<?php if ($errors): ?>
    <div class="alert alert-error" role="alert">
        <ul>
            <?php foreach ($errors as $er): ?><li><?= e($er) ?></li><?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form class="form-card" method="post" enctype="multipart/form-data" novalidate>
    <?= csrf_field() ?>

    <label for="judul">Judul</label>
    <input type="text" id="judul" name="judul" maxlength="150" required value="<?= e($data['judul']) ?>">

    <div class="row">
        <div>
            <label for="kategori">Kategori</label>
            <select id="kategori" name="kategori" required>
                <?php foreach (KATEGORI as $k): ?>
                    <option value="<?= e($k) ?>" <?= $data['kategori'] === $k ? 'selected' : '' ?>><?= e($k) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <label for="status">Status</label>
            <select id="status" name="status" required>
                <option value="publish" <?= $data['status'] === 'publish' ? 'selected' : '' ?>>Publish (tampil ke visitor)</option>
                <option value="draft" <?= $data['status'] === 'draft' ? 'selected' : '' ?>>Draft (hanya admin)</option>
            </select>
        </div>
    </div>

    <label for="ringkasan">Ringkasan <small>(10–255 karakter)</small></label>
    <textarea id="ringkasan" name="ringkasan" rows="2" maxlength="255" required><?= e($data['ringkasan']) ?></textarea>

    <label for="isi">Isi informasi</label>
    <textarea id="isi" name="isi" rows="10" required><?= e($data['isi']) ?></textarea>

    <label for="gambar">Gambar <small>(JPG/PNG/WEBP, maks. 2 MB<?= !empty($data['gambar']) ? '; kosongkan jika tidak diganti' : '' ?>)</small></label>
    <?php if (!empty($data['gambar'])): ?>
        <img class="thumb" src="../uploads/<?= e($data['gambar']) ?>" alt="Gambar saat ini">
    <?php endif; ?>
    <input type="file" id="gambar" name="gambar" accept="image/jpeg,image/png,image/webp" data-preview="#preview">
    <img id="preview" class="thumb" alt="Pratinjau gambar baru" hidden>

    <label for="kredit_foto">Kredit foto <small>(opsional)</small></label>
    <input type="text" id="kredit_foto" name="kredit_foto" maxlength="150" value="<?= e($data['kredit_foto']) ?>">

    <div class="actions">
        <button type="submit" class="btn"><?= e($judulTombol) ?></button>
        <a class="btn btn-light" href="informasi.php">Batal</a>
    </div>
</form>
