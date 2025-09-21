<!-- headeradmin.php -->
<header>
  <nav class="navbar-admin">
    <div class="logo">
      <h1>Culture Béninoise</h1>
    </div>
    <ul class="nav-links">
      <li><a href="index.php">Accueil</a></li>
    </ul>
    <div class="admin-text">
      <p>Espace Administration</p>
    </div>
  </nav>
</header>
<style>
    /* Navbar admin */
.navbar-admin {
  display: flex;
  justify-content: space-between;
  align-items: center;
  background-color: #2c3e50; /* nouvelle couleur : bleu nuit, tu peux changer */
  padding: 15px 30px;
  border-bottom: 3px solid #f39c12; /* petit effet */
}

.navbar-admin .logo h1 {
  color: #f1c40f;
  margin: 0;
  font-size: 1.5rem;
}

.navbar-admin .nav-links {
  list-style: none;
  margin: 0;
  padding: 0;
}

.navbar-admin .nav-links li {
  display: inline-block;
  margin-left: 20px;
}

.navbar-admin .nav-links a {
  text-decoration: none;
  color: #ecf0f1;
  font-weight: bold;
  transition: color 0.3s ease;
}

.navbar-admin .nav-links a:hover {
  color: #f39c12;
}

.navbar-admin .admin-text {
  font-size: 0.9rem;
  color: #bdc3c7;
  font-style: italic;
}


</style>