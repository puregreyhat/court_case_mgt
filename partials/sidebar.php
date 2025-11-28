<style>
  /* ==========================================================
   SUPER MODERN GLASSMORPHIC NAVBAR – LAVENDER THEME
========================================================== */

  :root {
    --nav-bg: rgba(255, 255, 255, 0.45);
    --nav-blur: blur(18px);
    --nav-active: #6c63ff;
    --nav-text: #3d3d3d;
    --nav-hover: rgba(108, 99, 255, 0.18);
    --nav-active-bg: rgba(108, 99, 255, 0.22);
  }

  /* NAVBAR WRAPPER */
  .topnav {
    width: 100%;
    height: 78px;
    display: flex;
    align-items: center;
    padding: 0 30px;
    backdrop-filter: var(--nav-blur);
    background: var(--nav-bg);
    border-bottom: 2px solid rgba(255, 255, 255, 0.35);
    position: fixed;
    top: 0;
    left: 0;
    z-index: 999;
    border-radius: 0 0 18px 18px;
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
    transition: .3s ease;
  }

  /* LOGO BOX */
  .logo-box {
    width: 52px;
    height: 52px;
    border-radius: 15px;
    background: linear-gradient(145deg, #6c63ff, #8c84ff);
    display: flex;
    justify-content: center;
    align-items: center;
    color: white;
    font-weight: 800;
    font-size: 22px;
    box-shadow: 0 8px 18px rgba(108, 99, 255, 0.4);
    margin-right: 25px;
    transition: .3s ease;
  }

  .logo-box:hover {
    transform: scale(1.05) rotate(2deg);
    box-shadow: 0 12px 28px rgba(108, 99, 255, 0.55);
  }

  /* NAV LINKS WRAPPER */
  .nav-links {
    display: flex;
    align-items: center;
    gap: 18px;
    overflow-x: auto;
    scrollbar-width: none;
    /* Firefox */
  }

  .nav-links::-webkit-scrollbar {
    display: none;
  }

  /* NAV BUTTONS (Slider look) */
  .nav-btn {
    color: var(--nav-text);
    text-decoration: none;
    font-size: 15px;
    padding: 10px 20px;
    border-radius: 12px;
    font-weight: 600;
    position: relative;
    transition: .25s ease;
  }

  /* HOVER EFFECT */
  .nav-btn:hover {
    background: var(--nav-hover);
    color: var(--nav-active);
    transform: translateY(-2px);
  }

  /* ACTIVE TAB (Slider style) */
  .nav-btn.active {
    background: var(--nav-active-bg);
    border: 2px solid var(--nav-active);
    color: var(--nav-active);
    box-shadow: 0 5px 14px rgba(108, 99, 255, 0.3);
    transform: translateY(-3px);
  }

  /* LOGOUT BUTTON RED */
  .logout {
    color: #ff3b3b !important;
    font-weight: 700;
  }

  .logout:hover {
    background: rgba(255, 59, 59, 0.15);
    transform: translateY(-2px);
  }
</style>


<div class="topnav">

  <!-- LOGO -->
  <div class="logo-box">IN</div>

  <!-- NAV ITEMS -->
  <div class="nav-links">

    <a href="dashboard.php" class="nav-btn <?= basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : '' ?>">Home</a>

    <a href="add_case.php" class="nav-btn <?= basename($_SERVER['PHP_SELF']) == 'add_case.php' ? 'active' : '' ?>">File Case</a>

    <a href="view_cases.php" class="nav-btn <?= basename($_SERVER['PHP_SELF']) == 'view_cases.php' ? 'active' : '' ?>">Cases</a>

    <a href="add_judge.php" class="nav-btn <?= basename($_SERVER['PHP_SELF']) == 'add_judge.php' ? 'active' : '' ?>">Add
      Judge</a>

    <a href="view_judges.php"
      class="nav-btn <?= basename($_SERVER['PHP_SELF']) == 'view_judges.php' ? 'active' : '' ?>">Judges</a>

    <a href="allot_case.php" class="nav-btn <?= basename($_SERVER['PHP_SELF']) == 'allot_case.php' ? 'active' : '' ?>">Allot</a>

    <a href="add_hearing.php"
      class="nav-btn <?= basename($_SERVER['PHP_SELF']) == 'add_hearing.php' ? 'active' : '' ?>"> Add Hearings</a>

    <a href="view_hearings.php"
      class="nav-btn <?= basename($_SERVER['PHP_SELF']) == 'view_hearings.php' ? 'active' : '' ?>">Hearings</a>

    <a href="logout.php" class="nav-btn logout">Logout</a>

  </div>
</div>