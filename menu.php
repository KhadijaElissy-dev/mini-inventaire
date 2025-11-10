<style>
  .navbar {
    background: linear-gradient(90deg,#2c3e50,#34495e);
    padding: 12px 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow:0 3px 8px rgba(0,0,0,0.12);
  }
  .navbar .brand {
    color: white;
    font-size: 18px;
    font-weight: bold;
    letter-spacing: 1px;
  }
  .navbar nav a {
    color: #ecf0f1;
    margin-left: 15px;
    text-decoration: none;
    font-weight: 600;
    font-size: 14px;
  }
  .navbar nav a:hover {
    color: #1abc9c;
  }
</style>

<div class="navbar">
  <div class="brand">🏛️ Mini Inventaire</div>
  <nav>
    <a href="dashboard.php">🏠 Tableau de bord</a>
    <a href="materiels.php">📦 Matériels</a>
    <a href="categories.php">📂 Catégories</a>
    <a href="emplacements.php">📍 Emplacements</a>
    <a href="logout.php">🚪 Déconnexion</a>
  </nav>
</div>