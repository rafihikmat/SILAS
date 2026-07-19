<h3>Statistik Keanggotaan</h3>
<table class="table">
    <thead>
        <tr>
            <th>Nama</th>
            <th>Tanggal Bergabung</th>
            <th>Status</th>
            <th>Email</th>
            <th>Jenis Kelamin</th>
            <th>Minat</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($anggota as $a): ?>
            <tr>
                <td><?= $a->nama ?></td>
                <td><?= date('d-m-Y', strtotime($a->date_created)) ?></td>
                <td><?= $a->is_active ? 'Aktif' : 'Tidak Aktif' ?></td>
                <td><?= $a->email ?></td>
                <td><?= $a->jenis_kelamin ?></td>
                <td><?= $a->minat ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>