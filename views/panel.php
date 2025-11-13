<?php require __DIR__ . '/partials/header.php'; ?>

<main class="container">
  <section id="stations-section">
    <ul id="stations-list" class="stations-list">
      <!-- elementos generados por JS -->
    </ul>
  </section>

  <!-- Template -->
  <template id="station-template">
    <li class="station-item">
      <div class="card">
        <div class="card-body">
          <h2 class="apodo"></h2>
          <div class="ubicacion"></div>
          <div class="meta">
            <span class="visitas"></span>
            <span class="status"></span>
          </div>
        </div>
      </div>
    </li>
  </template>
</main>

<?php require __DIR__ . '/partials/footer.php'; ?>
