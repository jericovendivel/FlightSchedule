<?php
require_once __DIR__ . "/includes/flights.php";

function minutes_between(DateTime $a, DateTime $b): int {
  return (int)(($b->getTimestamp() - $a->getTimestamp()) / 60);
}

function duration_text(DateTime $d, DateTime $a): string {
  $diff = $d->diff($a);
  return ($diff->days * 24 + $diff->h) . "h " . $diff->i . "m";
}

function status_badge(DateTime $now, DateTime $dep, DateTime $arr): array {
  $mins = minutes_between($now, $dep);
  if ($now < $dep) {
    return $mins <= 60 ? ["Boarding","badge boarding"] : ["On Time","badge ontime"];
  }
  if ($now < $arr) return ["Departed","badge departed"];
  return ["Arrived","badge arrived"];
}

$nowUtc = new DateTime("now", new DateTimeZone("UTC"));
include "includes/header.php";
?>

<main class="container">

<h2>Domestic Flights</h2>
<div class="grid">
<?php foreach($domesticFlights as $f):
  $dep = new DateTime($f["dep"], new DateTimeZone($f["originTZ"]));
  $depUtc = clone $dep; $depUtc->setTimezone(new DateTimeZone("UTC"));
  $arrUtc = clone $depUtc; $arrUtc->add(new DateInterval("PT{$f["durationMin"]}M"));
  $arr = clone $arrUtc; $arr->setTimezone(new DateTimeZone($f["destTZ"]));
  [$status,$cls] = status_badge($nowUtc,$depUtc,$arrUtc);
?>
<article class="card">
  <div class="card-img">
    <img src="img/<?= htmlspecialchars($f["image"]) ?>" alt="Flight image">
  </div>
  <div class="card-body">
    <div class="card-top">
      <div>
        <h3><?= $f["flightNo"] ?></h3>
        <p class="airline"><?= $f["airline"] ?></p>
      </div>
      <span class="<?= $cls ?>"><?= $status ?></span>
    </div>

    <p class="route"><strong><?= $f["from"] ?></strong> → <strong><?= $f["to"] ?></strong></p>

    <div class="info">
      <div>
        <p class="label">Departure</p>
        <p class="value"><?= $dep->format("M j, Y g:i A") ?></p>
        <p class="tz"><?= $f["originTZ"] ?></p>
      </div>
      <div>
        <p class="label">Arrival</p>
        <p class="value"><?= $arr->format("M j, Y g:i A") ?></p>
        <p class="tz"><?= $f["destTZ"] ?></p>
      </div>
    </div>

    <div class="bottom">
      <p><b>Duration:</b> <?= duration_text($depUtc,$arrUtc) ?></p>
      <p><b>Departs in:</b> <?= minutes_between($nowUtc,$depUtc) ?> min</p>
    </div>
  </div>
</article>
<?php endforeach; ?>
</div>

<h2>International Flights</h2>
<div class="grid">
<?php foreach($internationalFlights as $f):
  $dep = new DateTime($f["dep"], new DateTimeZone($f["originTZ"]));
  $depUtc = clone $dep; $depUtc->setTimezone(new DateTimeZone("UTC"));
  $arrUtc = clone $depUtc; $arrUtc->add(new DateInterval("PT{$f["durationMin"]}M"));
  $arr = clone $arrUtc; $arr->setTimezone(new DateTimeZone($f["destTZ"]));
  [$status,$cls] = status_badge($nowUtc,$depUtc,$arrUtc);
?>
<article class="card">
  <div class="card-img">
    <img src="img/<?= htmlspecialchars($f["image"]) ?>" alt="Flight image">
  </div>
  <div class="card-body">
    <div class="card-top">
      <div>
        <h3><?= $f["flightNo"] ?></h3>
        <p class="airline"><?= $f["airline"] ?></p>
      </div>
      <span class="<?= $cls ?>"><?= $status ?></span>
    </div>

    <p class="route"><strong><?= $f["from"] ?></strong> → <strong><?= $f["to"] ?></strong></p>

    <div class="info">
      <div>
        <p class="label">Departure</p>
        <p class="value"><?= $dep->format("M j, Y g:i A") ?></p>
        <p class="tz"><?= $f["originTZ"] ?></p>
      </div>
      <div>
        <p class="label">Arrival</p>
        <p class="value"><?= $arr->format("M j, Y g:i A") ?></p>
        <p class="tz"><?= $f["destTZ"] ?></p>
      </div>
    </div>

    <div class="bottom">
      <p><b>Duration:</b> <?= duration_text($depUtc,$arrUtc) ?></p>
      <p><b>Departs in:</b> <?= minutes_between($nowUtc,$depUtc) ?> min</p>
    </div>
  </div>
</article>
<?php endforeach; ?>
</div>

</main>

<?php include "includes/footer.php"; ?>
