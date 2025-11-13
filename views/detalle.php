<?php require __DIR__ . '/partials/header.php'; ?>
<?php $chipid = $chipid ?? ''; ?>

<main class="container">
  <h2>Detalle estación: <?= htmlspecialchars($chipid) ?></h2>
  <div id="detalle-container">
    <p><strong>Apodo:</strong> <span id="apodo"></span></p>
    <p><strong>Ubicación:</strong> <span id="ubicacion"></span></p>
    <p><strong>Visitas:</strong> <span id="visitas"></span></p>
  </div>
</main>

<script>
  window.APP = window.APP || {};
  window.APP.chipid = "<?= $chipid ?>";
</script>
<script src="/assets/js/detalle.js" defer></script>

<?php require __DIR__ . '/partials/footer.php'; ?>
