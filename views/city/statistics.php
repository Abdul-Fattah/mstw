<!-- views/your-controller/statistics.php -->

<h2>Gender Statistics</h2>
<p>Male Count: <?= $maleCount ?></p>
<p>Female Count: <?= $femaleCount ?></p>

<h2>City Statistics</h2>
<?php foreach ($cityStatistics as $cityStat): ?>
    <p><?= $cityStat['name'] ?> Count: <?= $cityStat['count'] ?></p>
<?php endforeach; ?>
