<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Edit Event / Pengumuman</h1>

    <form method="post">
        <div class="form-group">
            <label for="info">Event / Pengumuman Terbaru</label>
            <textarea name="info" class="form-control" rows="4"
                required><?= isset($info['info_dashboard']) ? $info['info_dashboard'] : '' ?></textarea>
        </div>
        <button type="submit" name="submit" class="btn btn-primary">Simpan Perubahan</button>
    </form>

</div>