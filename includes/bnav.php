<?php
/**
 * Shared Navigation Shell — Obsidian Left Sidebar on Desktop, Compact Dock on Mobile
 */
$active_page = $active_page ?? 'home';
$session_role = $_SESSION['tp_role'] ?? 'job_seeker';
$nav_role = $nav_role ?? ($session_role === 'employer' ? 'employer' : 'seeker');
$user_name = trim((string)($_SESSION['tp_name'] ?? 'Chirag Patel'));

if ($nav_role === 'employer') {
    $nav_items = [
        ['home',       'employer-home.php',       'Discover',   'home'],
        ['jobs',       'employer-jobs.php',       'Job Posts',  'job'],
        ['interviews', 'employer-interviews.php', 'Interviews', 'video'],
        ['profile',    'employer-profile.php',    'Company',    'user'],
    ];
    $extra_links = [
        ['employer-search.php',        'Search Talent', 'search'],
        ['employer-notifications.php', 'Notifications', 'bell'],
        ['employer-settings.php',      'Settings',      'settings'],
    ];
    $role_badge = 'Employer Suite';
} else {
    $nav_items = [
        ['home',       'seeker-home.php',         'Discover',   'home'],
        ['jobs',       'seeker-jobs.php',         'Apply',      'job'],
        ['interviews', 'seeker-interviews.php',   'Interviews', 'video'],
        ['profile',    'seeker-profile.php',      'Profile',    'user'],
    ];
    $extra_links = [
        ['seeker-saved.php',         'Saved Roles',   'save'],
        ['seeker-notifications.php', 'Notifications', 'bell'],
        ['seeker-settings.php',      'Settings',      'settings'],
    ];
    $role_badge = 'Talent Workspace';
}
?>
<nav class="bnav" id="bnav" aria-label="Primary navigation">
  <div class="sb-brand">
    <a class="sb-logo" href="<?= e($nav_items[0][1]) ?>">
      <span class="sb-mark"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg></span>
      <span>Hire<b>Swipe</b>!</span>
    </a>
    <span class="sb-role"><?= e($role_badge) ?></span>
  </div>

  <div class="sb-links">
    <?php foreach ($nav_items as [$key, $href, $label, $icon]): ?>
      <a href="<?= e($href) ?>" class="<?= $active_page === $key ? 'on' : '' ?>">
        <span class="bi"><?= tp_ic($icon) ?></span><span class="bl"><?= e($label) ?></span>
      </a>
    <?php endforeach; ?>
  </div>

  <div class="sb-extra">
    <div class="sb-sep">Quick Access</div>
    <?php foreach ($extra_links as [$href, $label, $icon]): ?>
      <a href="<?= e($href) ?>">
        <span class="bi"><?= tp_ic($icon) ?></span><span class="bl"><?= e($label) ?></span>
      </a>
    <?php endforeach; ?>
  </div>

  <div class="sb-foot">
    <div class="sb-user">
      <div class="sb-uav"><?= e(strtoupper(substr($user_name, 0, 1) ?: 'C')) ?></div>
      <div class="sb-umeta">
        <b><?= e($user_name) ?></b>
        <form method="post" action="switch-role.php" style="margin:0"><?= tp_csrf_field() ?><button type="submit" style="border:0;background:none;padding:0;color:#ec4899;font:inherit;font-size:.76rem;font-weight:700;cursor:pointer;text-align:left">Switch workspace</button></form>
      </div>
    </div>
    <form method="post" action="logout.php" style="margin:0"><?= tp_csrf_field() ?><button type="submit" class="sb-out" style="width:100%;border:0;font:inherit;cursor:pointer">Sign Out</button></form>
  </div>
</nav>
