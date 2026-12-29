<?php
require_once dirname(__DIR__, 2) . '/includes/bootstrap.php';

$user = tp_require_auth();
if ($user['role'] === 'admin') tp_redirect('admin-dashboard.php');
$uid = (int)$user['id'];
if (tp_user_has_employer($uid) || tp_user_has_seeker($uid)) {
    tp_redirect_for_user($user);
}

$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $role = trim((string)($_POST['role'] ?? ''));
    if (!in_array($role, ['employer', 'job_seeker'], true)) {
        $err = 'Please select a valid role (Employer or Job Seeker).';
    } else {
        $stmt = tp_db()->prepare('UPDATE users SET role = :role, updated_at = NOW() WHERE id = :id AND (role IS NULL OR role = "")');
        $stmt->execute([':role' => $role, ':id' => (int)$user['id']]);
        $_SESSION['tp_role'] = $role;
        tp_redirect($role === 'employer' ? 'onboarding-employer.php' : 'onboarding-seeker.php');
    }
}

$current_role = (string)($user['role'] ?: 'employer');
$initials = strtoupper(substr(preg_replace('/[^A-Za-z]/', '', (string)$user['full_name']) ?: 'PY', 0, 2));
$flash = tp_flash_get();
$page_title = 'Choose Your Role | HireSwipe';
require dirname(__DIR__, 2) . '/includes/head.php';
?>
<body>
<header class="nav"><div class="nav-in">
<a class="brand" href="index.php"><span class="logo"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg></span>Hire<b>Swipe</b></a>
<div class="nav-actions"><span class="avatar"><?= e($initials) ?></span><form method="post" action="logout.php" style="display:inline"><?= tp_csrf_field() ?><button type="submit" class="btn btn-ghost" >Sign Out</button></form></div></div></header>
<main>
<div class="wrap">
<?php if ($flash): ?><div class="alert <?= e($flash['type']) ?> flash-banner"><span><?= e($flash['msg']) ?></span></div><?php endif; ?>
<?php if ($err !== ''): ?><div class="alert err flash-banner"><span><?= e($err) ?></span></div><?php endif; ?>
<div class="head"><span class="eyebrow">Choose Role</span><h1>How will you use HireSwipe?</h1><p>Pick a role to start setup. You can also add the other role later from your Profile.</p></div>

<form method="post" action="onboarding.php"><?= tp_csrf_field() ?>
<div class="roles">
  <label class="role <?= $current_role === 'employer' ? 'on' : '' ?>" data-role="employer" style="cursor:pointer;display:block">
    <input type="radio" name="role" value="employer" <?= $current_role === 'employer' ? 'checked' : '' ?> style="position:absolute;opacity:0;pointer-events:none">
    <span class="tick"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg></span>
    <div class="ic"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg></div>
    <h3>Looking for an Employee</h3>
    <p>Post roles and discover verified talent.</p>
  </label>

  <label class="role <?= $current_role === 'job_seeker' ? 'on' : '' ?>" data-role="job_seeker" style="cursor:pointer;display:block">
    <input type="radio" name="role" value="job_seeker" <?= $current_role === 'job_seeker' ? 'checked' : '' ?> style="position:absolute;opacity:0;pointer-events:none">
    <span class="tick"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg></span>
    <div class="ic"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg></div>
    <h3>Looking for Work</h3>
    <p>Get discovered and find roles that fit.</p>
  </label>
</div>
<div class="actions"><button type="submit" class="btn btn-primary" id="continue">Continue</button></div>
</form>
</div>
</main>
<footer class="footer">&copy; 2026 HireSwipe. Matching talent with vision.</footer>
<script src="assets/js/app.js"></script>
</body></html>
