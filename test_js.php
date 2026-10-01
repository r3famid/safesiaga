<?php
require 'admin/config.php';
$sejarahs = [];
$res = $conn->query("SELECT * FROM sejarah ORDER BY id ASC");
if($res) while($r = $res->fetch_assoc()) $sejarahs[] = $r;

$sejarah_fotos = [];
$res = $conn->query("SELECT * FROM sejarah_foto");
if($res) while($r = $res->fetch_assoc()) {
    $sejarah_fotos[$r['sejarah_id']][] = $r['foto_url'];
}
?>
const historyDatabase = {
<?php foreach($sejarahs as $sej): ?>
  '<?= $sej['slug'] ?>': {
    title: <?= json_encode($sej['judul']) ?>,
    year: <?= json_encode($sej['tahun']) ?>,
    location: <?= json_encode($sej['lokasi']) ?>,
    icon: <?= json_encode($sej['icon']) ?>,
    magnitude: <?= json_encode($sej['kekuatan']) ?>,
    casualties: <?= json_encode($sej['korban']) ?>,
    date: <?= json_encode($sej['tanggal']) ?>,
    videoUrl: <?= json_encode($sej['video_url']) ?>,
    chronology: <?= json_encode($sej['kronologi']) ?>,
    lessons: <?= $sej['pelajaran'] ?>,
    fotos: <?= json_encode(isset($sejarah_fotos[$sej['id']]) ? $sejarah_fotos[$sej['id']] : []) ?>
  },
<?php endforeach; ?>
};
