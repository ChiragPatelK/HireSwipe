<?php
require_once dirname(__DIR__, 2) . '/includes/bootstrap.php';
$user = tp_require_employer();
$uid = (int)$user['id'];

$pdo=tp_db();
if ($_SERVER['REQUEST_METHOD']==='POST') {
  $jid=(int)($_POST['job_id']??0); $action=$_POST['job_action']??'';
  if ($action==='close') $q=$pdo->prepare("UPDATE jobs SET status='closed' WHERE id=? AND employer_id=? AND is_deleted=0");
  elseif ($action==='reopen') $q=$pdo->prepare("UPDATE jobs SET status='active' WHERE id=? AND employer_id=? AND is_deleted=0 AND deadline>=CURDATE()");
  elseif ($action==='delete') $q=$pdo->prepare("UPDATE jobs SET is_deleted=1 WHERE id=? AND employer_id=?");
  else $q=null;
  if($q){$q->execute([$jid,$uid]); tp_flash_set($q->rowCount()?($action==='delete'?'Job deleted successfully.':'Job status updated.'):'No change: check ownership and application deadline.', $q->rowCount()?'ok':'err');}
  tp_redirect('employer-jobs.php');
}
$ep = tp_get_employer_profile_db($uid);
$all_jobs = tp_db_employer_jobs($uid);
$flash = tp_flash_get();

$page_title  = 'Post Job | HireSwipe';
$extra_css   = ['assets/css/employer.css'];
$nav_role    = 'employer';
$active_page = 'jobs';
require dirname(__DIR__, 2) . '/includes/head.php';
?>
<body class="emp" data-page="jobs">
<div class="app">

<div class="topbar">
  <div style="flex:1">
    <h1>Posted jobs</h1>
    <p style="color:var(--muted);font-size:.82rem" id="jcount"><?= count($all_jobs) ?> active listing<?= count($all_jobs) === 1 ? '' : 's' ?></p>
  </div>
  <a class="btn btn-primary sm" href="employer-create-job.php" id="openpost"><?= tp_ic('plus') ?>New Post Job</a>
</div>

<?php if ($flash): ?>
  <div class="alert <?= e($flash['type']) ?> flash-banner"><span><?= e($flash['msg']) ?></span></div>
<?php endif; ?>

<div class="list grid-2" id="jobs">
  <?php foreach ($all_jobs as $i => $j): ?>
    <?php
      $sal_text = $j['sal'] ?? ('₹' . tp_lpa($j['min'] ?? 6) . '–' . tp_lpa($j['max'] ?? 10) . ' LPA');
      $skills   = $j['skills'] ?? [];
    ?>
    <article class="jcard">
      <div>
        <div class="jtop">
          <?= tp_company_logo($j['company'] ?? ($ep['company_name'] ?: 'VertexLabs Pvt. Ltd.'), 44) ?>
          <div>
            <h3><?= e($j['title']) ?></h3>
            <p><?= e($j['company'] ?? ($ep['company_name'] ?: 'VertexLabs Pvt. Ltd.')) ?></p>
          </div>
        </div>

        <div class="badges">
          <span class="badge b1"><?= e($j['employment']) ?></span>
          <span class="badge"><?= e($j['qualification'] ?? 'Graduate') ?></span>
          <span class="badge b2"><?= e($j['workplace'] ?? 'Hybrid') ?></span>
        </div>

        <div class="jgrid">
          <div class="kv"><span>Experience</span><b><?= e($j['exp']) ?></b></div>
          <div class="kv"><span>Expected salary</span><b><?= e($sal_text) ?></b></div>
          <div class="kv"><span>Vacancies</span><b><?= (int)($j['vacancies'] ?? 1) ?> opening<?= ((int)($j['vacancies'] ?? 1)) === 1 ? '' : 's' ?></b></div>
          <div class="kv"><span>Deadline</span><b><?= e($j['deadline'] ?? 'Open') ?></b></div>
          <div class="kv full"><span>Job location</span><b><?= e($j['location']) ?></b></div>
        </div>

        <?php if (!empty($j['description'])): ?>
          <p class="jdesc"><?= e($j['description']) ?></p>
        <?php endif; ?>

        <?php if (!empty($skills)): ?>
          <div class="tags">
            <?php foreach ($skills as $sk): ?><span class="tag sm"><?= e($sk) ?></span><?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>

      <div>
        <div class="jfoot">
          <span>Posted <?= e($j['posted'] ?? 'Just now') ?> · <?= (int)($j['applicants'] ?? 0) ?> applicant<?= ((int)($j['applicants'] ?? 0)) === 1 ? '' : 's' ?></span>
          <div style="display:flex;gap:.75rem;align-items:center"><a class="small-btn" href="employer-create-job.php?edit=<?= (int)$j['id'] ?>">Edit</a><button type="button" class="small-btn" data-map="<?= $i ?>" data-loc="<?= e($j['location']) ?>">View on map</button></div>
        </div>
        <div style="display:flex;flex-wrap:wrap;gap:.5rem;margin-top:.6rem">
          <a class="btn btn-ghost sm" href="employer-applicants.php?job_id=<?= (int)$j['id'] ?>">View applicants</a>
          <form method="post"><?= tp_csrf_field() ?><input type="hidden" name="job_id" value="<?= (int)$j['id'] ?>">
          <button class="btn btn-ghost sm" name="job_action" value="<?= $j['status']==='active'?'close':'reopen' ?>"><?= $j['status']==='active'?'Close / archive':'Reopen' ?></button></form>
          <form method="post" onsubmit="return confirm('Are you sure you want to delete this job?');"><?= tp_csrf_field() ?><input type="hidden" name="job_id" value="<?= (int)$j['id'] ?>">
          <button class="btn btn-ghost sm" style="color:var(--err)" name="job_action" value="delete">Delete</button></form>
        </div><div class="mapbox hidden" id="map<?= $i ?>"></div>
      </div>
    </article>
  <?php endforeach; ?>
</div>

</div>
<?php require dirname(__DIR__, 2) . '/includes/bnav.php'; ?>
<script src="assets/js/employer.js?v=2"></script>
</body></html>
