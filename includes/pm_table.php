<?php

$data = mysqli_query(
    $conn,
    "
    SELECT *
    FROM placeholder_fields
    ORDER BY id DESC
    "
);

?>

<div class="table-wrapper">

<table>

<thead>

<tr>

<th>Nama Form</th>
<th>Kode Placeholder</th>
<th>Keterangan</th>
<th>Bagian</th>
<th>Input</th>
<th>Status</th>
<th>Aksi</th>

</tr>

</thead>

<tbody>

<?php if(mysqli_num_rows($data) > 0){ ?>

<?php while($row = mysqli_fetch_assoc($data)){ ?>

<tr>

<td>

<div class="table-title">

<?php
echo htmlspecialchars(
    $row['label_form']
);
?>

</div>

</td>

<td>

<span class="code">

<?php
echo htmlspecialchars(
    $row['nama_placeholder']
);
?>

</span>

</td>

<td>

<div class="description">

<?php

if(!empty($row['tag_word'])){

    echo nl2br(
        htmlspecialchars(
            $row['tag_word']
        )
    );

}else{

    echo '<span class="empty-text">
    Tidak ada keterangan
    </span>';

}

?>

</div>

</td>

<td>

<?php

$bagian =
$row['bagian_form'];

if($bagian == 'utama'){

    echo '
    <span class="badge bagian-utama">
    Data Utama
    </span>
    ';

}elseif($bagian == 'pasangan'){

    echo '
    <span class="badge bagian-pasangan">
    Pasangan
    </span>
    ';

}else{

    echo '
    <span class="badge bagian-perumahan">
    Perumahan
    </span>
    ';

}

?>

</td>

<td>

<span class="badge input-type">

<?php
echo htmlspecialchars(
    strtoupper(
        $row['type_input']
    )
);
?>

</span>

</td>

<td>

<?php if($row['wajib_diisi'] == 1){ ?>

<span class="badge required">
Wajib
</span>

<?php }else{ ?>

<span class="badge optional">
Opsional
</span>

<?php } ?>

</td>

<td>

<a
href="?hapus=<?php echo $row['id']; ?>"
class="delete-btn"
onclick="return confirm('Yakin ingin menghapus placeholder ini?')">

<i class="fa-solid fa-trash"></i>
Hapus

</a>

</td>

</tr>

<?php } ?>

<?php }else{ ?>

<tr>

<td colspan="7">

<div class="empty-wrapper">

<div class="empty-icon">
📂
</div>

<div class="empty-title">
Belum ada placeholder
</div>

<div class="empty-desc">
Tambahkan placeholder baru
agar muncul otomatis di form.
</div>

</div>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>