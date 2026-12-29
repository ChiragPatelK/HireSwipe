<?php
require_once dirname(__DIR__, 2) . '/includes/bootstrap.php';
$user = tp_require_seeker();
$uid = (int)$user['id'];
$pdo = tp_db();

$all_jobs = tp_db_seeker_jobs($uid);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $act = $_POST['seeker_action'] ?? '';
    $jid = (int)($_POST['job_id'] ?? 0);

    if ($act === 'swipe_apply' && $jid > 0) {
        $stJ = $pdo->prepare('SELECT title, company FROM jobs WHERE id = :jid LIMIT 1');
        $stJ->execute([':jid' => $jid]);
        $jRow = $stJ->fetch();
        if ($jRow) {
            if (tp_db_apply_job($uid, $jid, 'Applied')) {
                tp_flash_set('Interested / Applied to ' . $jRow['title'] . ' at ' . $jRow['company'] . '!', 'ok');
            } else {
                tp_flash_set('Application not submitted (already applied or job unavailable): ' . $jRow['title'] . '.', 'err');
            }
        }
        tp_redirect('seeker-home.php');
    } elseif ($act === 'swipe_skip' && $jid > 0) {
        $pdo->prepare(
            "INSERT INTO job_actions (seeker_id, job_id, action) VALUES (:sid, :jid, 'skipped')
             ON DUPLICATE KEY UPDATE action = 'skipped', updated_at = NOW()"
        )->execute([':sid' => $uid, ':jid' => $jid]);
        tp_redirect('seeker-home.php');
    } elseif ($act === 'mark_pop_read') {
        $pdo->prepare("UPDATE notifications SET is_read = 1, is_fresh = 0, updated_at = NOW() WHERE user_id = :uid AND audience = 'seeker'")
            ->execute([':uid' => $uid]);
        tp_redirect('seeker-home.php');
    }
}

$sp = tp_get_seeker_profile_db($uid);
$swipe_queue = array_values(array_filter($all_jobs, fn($j) => !$j['is_applied'] && ($j['ja_action'] ?? '') !== 'skipped'));
$mySkills=array_map(fn($s)=>strtolower(trim($s)),explode(',',(string)$sp['skills']));
usort($swipe_queue,fn($a,$b)=>count(array_intersect($mySkills,array_map('strtolower',$b['skills']))) <=> count(array_intersect($mySkills,array_map('strtolower',$a['skills']))));

$unread_cnt = tp_db_unread_count($uid, 'seeker');
$pop_notifs = array_slice(tp_db_notifications($uid, 'seeker'), 0, 4);
$flash = tp_flash_get();

$page_title  = 'Home | HireSwipe';
$extra_css   = ['assets/css/employer.css', 'assets/css/home.css'];
$nav_role    = 'seeker';
$active_page = 'home';
require dirname(__DIR__, 2) . '/includes/head.php';
?>
<body class="emp" data-page="home">
<div class="app">

  <header class="hbar">
    <a href="seeker-profile.php" class="me-av" style="background-image:url(<?= e($sp['photo'] ?: 'assets/img/user.svg') ?>)" aria-label="Profile"></a>
    <form action="seeker-jobs.php" method="get" class="hsearch">
      <input type="hidden" name="tab" value="more">
      <?= tp_ic('search') ?>
      <input id="hq" name="q" type="search" placeholder="Search employer-posted jobs, skills…" autocomplete="off">
    </form>
    <div class="bellwrap" id="bellwrap">
      <button type="button" class="bell" id="bell" aria-label="Notifications" aria-haspopup="true" aria-expanded="false">
        <?= tp_ic('bell') ?>
        <?php if ($unread_cnt > 0): ?><span class="dot"><?= $unread_cnt ?></span><?php endif; ?>
      </button>
      <div class="npop" id="npop" hidden role="dialog" aria-label="Notifications">
        <div class="npop-h">
          <div><h2>Notifications</h2><small><?= $unread_cnt ? $unread_cnt . ' new' : 'All caught up' ?></small></div>
          <form method="post" action="seeker-home.php"><?= tp_csrf_field() ?><button type="submit" name="seeker_action" value="mark_pop_read" class="small-btn">Mark all read</button></form>
        </div>
        <div class="npop-list">
          <?php foreach ($pop_notifs as $n): ?>
            <div class="nitem">
              <div class="nimg" style="background-image:url(<?= e($n['img']) ?>)"></div>
              <div class="nbody"><h3><?= e($n['title']) ?></h3><p><?= e($n['desc']) ?></p></div>
              <span class="ntime"><?= e($n['time']) ?></span>
            </div>
          <?php endforeach; ?>
        </div>
        <a class="npop-f" href="seeker-notifications.php">See all notifications</a>
      </div>
    </div>
  </header>

  <?php $sub = tp_get_subscription($uid); if ($sub['expired']): ?>
    <div class="alert err flash-banner"><span>Your free 14 days trial has expired. Please choose a paid plan to continue. <a href="plans.php" style="font-weight:700;text-decoration:underline">Update Plan</a></span></div>
  <?php endif; ?>
  <?php if ($flash): ?><div class="alert <?= e($flash['type']) ?> flash-banner"><span><?= e($flash['msg']) ?></span></div><?php endif; ?>

  <div class="bento-grid">
  <div class="bento-main">
  <p id="hint">
    <?= !empty($swipe_queue) ? count($swipe_queue) . ' job' . (count($swipe_queue) === 1 ? '' : 's') . ' left · swipe right to show interest, left to skip' : 'No data found' ?>
  </p>

  <?php if (!empty($swipe_queue)): ?>
    <div class="deck job-deck" id="job-deck" data-php-job-swipe="1">
      <?php
        $stack = array_reverse(array_slice($swipe_queue, 0, 3));
        $top_job = end($stack);
        $colors = tp_company_colors();
      ?>
      <?php foreach ($stack as $idx => $j): ?>
        <?php
          $depth = count($stack) - 1 - $idx;
          $pair  = $colors[$j['company']] ?? ['#3445d1', '#17236b'];
          $init  = strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $j['company']) ?: 'TP', 0, 2));
        ?>
        <article class="swipe-card job-swipe-card" style="transform:translateY(<?= $depth * 12 ?>px) scale(<?= 1 - $depth * 0.05 ?>);<?= $depth > 0 ? 'pointer-events:none;' : '' ?>">
          <div class="stamp yes">INTERESTED</div>
          <div class="stamp no">SKIP</div>
          <div class="jsc-top" style="background:linear-gradient(135deg,<?= e($pair[0]) ?>,<?= e($pair[1]) ?>)">
            <div class="jsc-head">
              <span class="jsc-co"><span class="jsc-mono"><?= e($init) ?></span><?= e($j['company']) ?></span>
              <span class="jsc-wp"><?= e($j['workplace'] ?? 'Hybrid') ?></span>
            </div>
            <div class="jsc-title">
              <h3><?= e($j['title']) ?></h3>
              <p><?= tp_ic('pin') ?><?= e($j['location']) ?> · <?= e($j['employment']) ?></p>
            </div>
          </div>
          <div class="jsc-body">
            <div class="jsc-metrics">
              <div class="jsc-box"><span>Salary</span><b>₹<?= tp_lpa($j['min']) ?>–<?= tp_lpa($j['max']) ?> LPA</b></div>
              <div class="jsc-box"><span>Experience</span><b><?= e($j['exp']) ?></b></div>
            </div>
            <p class="jsc-desc"><?= e($j['description'] ?? 'Exciting opportunity posted by an employer on HireSwipe.') ?></p>
            <div class="tags" style="margin-top:0">
              <?php foreach (array_slice($j['skills'] ?? [], 0, 4) as $sk): ?>
                <span class="tag sm"><?= e($sk) ?></span>
              <?php endforeach; ?>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>

    <form method="post" action="seeker-home.php" id="form-job-skip" class="hidden"><?= tp_csrf_field() ?>
      <input type="hidden" name="seeker_action" value="swipe_skip">
      <input type="hidden" name="job_id" value="<?= (int)$top_job['id'] ?>">
    </form>
    <form method="post" action="seeker-home.php" id="form-job-apply" class="hidden"><?= tp_csrf_field() ?>
      <input type="hidden" name="seeker_action" value="swipe_apply">
      <input type="hidden" name="job_id" value="<?= (int)$top_job['id'] ?>">
    </form>

    <div class="swipe-actions">
      <button type="submit" form="form-job-skip" class="round no" aria-label="Skip job" title="Skip"><?= tp_ic('x') ?></button>
      <button type="submit" form="form-job-apply" class="round yes" aria-label="Like / Interested" title="Like / Interested"><?= tp_ic('check') ?></button>
    </div>
  <?php else: ?>
    <div class="empty" id="empty" style="background:#fff;border:1px solid var(--line);border-radius:18px;padding:3rem 1.25rem;box-shadow:var(--shadow)">
      <div class="em-ic"><?= tp_ic('deck') ?></div>
      <h2>No data found</h2>
      <p style="max-width:340px;margin:.4rem auto 1.25rem">You've reviewed every available job for now. Explore more roles through the Apply tab.</p>
      <div style="display:flex;gap:.6rem;justify-content:center;flex-wrap:wrap">
        <a href="seeker-jobs.php?tab=more" class="btn btn-primary sm">Explore More Jobs</a>
      </div>
    </div>
  <?php endif; ?>
  </div>
  <aside class="bento-side">
    <div class="bento-card">
      <h3>Career Overview</h3>
      <div class="bento-stats">
        <div class="bento-stat"><b><?= count($swipe_queue) ?></b><span>Roles to Review</span></div>
        <div class="bento-stat"><b><?= (int)$unread_cnt ?></b><span>Unread Alerts</span></div>
      </div>
    </div>
    <div class="bento-card">
      <h3>Quick Access</h3>
      <div class="bento-links">
        <a class="bento-link" href="seeker-jobs.php"><span>Browse &amp; Apply</span><span>&rarr;</span></a>
        <a class="bento-link" href="seeker-saved.php"><span>Saved Roles</span><span>&rarr;</span></a>
        <a class="bento-link" href="seeker-interviews.php"><span>My Interviews</span><span>&rarr;</span></a>
        <a class="bento-link" href="seeker-edit-profile.php"><span>Update Profile &amp; CV</span><span>&rarr;</span></a>
      </div>
    </div>
  </aside>
  </div>

</div>
<?php require dirname(__DIR__, 2) . '/includes/bnav.php'; ?>
<script src="assets/js/seeker.js?v=3"></script>
</body></html>
