<!DOCTYPE html>
<html lang="bs">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>User Management – php-mysql-backend</title>
  <link rel="stylesheet" href="assets/style.css" />
  <!-- SweetAlert2 – Bonus -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

<!-- ── Header ── -->
<header class="header">
  <div>
    <h1>👥 User Management</h1>
    <div class="subtitle">php-mysql-backend · CRUD aplikacija</div>
  </div>
  <div class="badge">Softver inženjering 2025/26</div>
</header>

<div class="container">

  <!-- ── Stats ── -->
  <div class="stats-bar">
    <div class="stat-item">
      <div class="stat-value" id="total-count">—</div>
      <div class="stat-label">Ukupno korisnika</div>
    </div>
    <div class="stat-item">
      <div class="stat-value" style="color:var(--green)">CRUD</div>
      <div class="stat-label">Sistem aktivan</div>
    </div>
    <div class="stat-item">
      <div class="stat-value" style="color:var(--accent2)">PDO</div>
      <div class="stat-label">Sigurna konekcija</div>
    </div>
  </div>

  <div class="grid">

    <!-- ── Left: Form ── -->
    <div class="card">
      <div class="card-title"><span>✏️</span> <span id="form-title">Dodaj korisnika</span></div>

      <div id="alert-box" class="alert"></div>

      <form id="user-form" novalidate>
        <div class="form-group">
          <label for="f-ime">Ime</label>
          <input type="text" id="f-ime" name="ime" placeholder="npr. Amila" autocomplete="off" />
          <div class="field-error" data-for="ime"></div>
        </div>

        <div class="form-group">
          <label for="f-prezime">Prezime</label>
          <input type="text" id="f-prezime" name="prezime" placeholder="npr. Hodžić" autocomplete="off" />
          <div class="field-error" data-for="prezime"></div>
        </div>

        <div class="form-group">
          <label for="f-email">Email adresa</label>
          <input type="email" id="f-email" name="email" placeholder="npr. amila@email.com" autocomplete="off" />
          <div class="field-error" data-for="email"></div>
        </div>

        <button type="submit" class="btn btn-primary" id="submit-btn">➕ Dodaj korisnika</button>
        <button type="button" class="btn btn-cancel" id="cancel-btn" style="display:none;">✕ Odustani</button>
      </form>
    </div>

    <!-- ── Right: Table ── -->
    <div class="card">
      <div class="card-title"><span>📋</span> Svi korisnici</div>

      <!-- Search – Bonus -->
      <div class="search-bar">
        <input type="text" id="search-input" placeholder="🔍 Pretraži po imenu ili emailu..." />
      </div>

      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th>#</th>
              <th>Ime i prezime</th>
              <th>Email</th>
              <th>Datum</th>
              <th>Akcija</th>
            </tr>
          </thead>
          <tbody id="table-body">
            <tr><td colspan="5" class="loading">⏳ Učitavam korisnike...</td></tr>
          </tbody>
        </table>
      </div>

      <!-- Pagination – Bonus -->
      <div id="pagination" class="pagination"></div>
    </div>

  </div>
</div>

<script src="assets/script.js"></script>
</body>
</html>
