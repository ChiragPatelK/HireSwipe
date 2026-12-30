<?php
require_once dirname(__DIR__, 2) . '/includes/bootstrap.php';

$user = tp_require_auth();
if (($user['role'] ?? '') === 'admin') tp_redirect('admin-dashboard.php');
$uid = (int)$user['id'];
$sp = tp_get_seeker_profile_db($uid);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name       = trim((string)($_POST['full_name'] ?? $user['full_name']));
    $age             = trim((string)($_POST['age'] ?? ''));
    $city            = trim((string)($_POST['city'] ?? ''));
    $latitude        = trim((string)($_POST['latitude'] ?? ''));
    $longitude       = trim((string)($_POST['longitude'] ?? ''));
    $nationality     = trim((string)($_POST['nationality'] ?? ''));
    $qualification   = trim((string)($_POST['qualification'] ?? ''));
    $experience      = trim((string)($_POST['experience'] ?? ''));
    $expected_ctc    = trim((string)($_POST['expected_ctc'] ?? ''));
    $employment_type = trim((string)($_POST['employment_type'] ?? 'Full time'));
    $industries      = array_values(array_filter(array_map('trim', (array)($_POST['industries'] ?? []))));
    $ticket_names    = array_slice((array)($_POST['ticket_names'] ?? []), 0, 5);
    $valid_tickets   = array_values(array_filter(array_map('trim', $ticket_names)));

    $photo_path = $sp['photo'];
    $resume_path = $sp['resume'];
    $cv_name = $sp['cv_name'];
    $resume_size = $sp['resume_size'];
    $resume_date = $sp['resume_date'];
    $has_photo = !empty($photo_path) && $photo_path !== 'assets/img/user.svg';
    $has_cv = !empty($resume_path);

    if ($full_name === '' || !ctype_digit($age) || (int)$age < 14 || $city === '' || $nationality === '' || $qualification === '' || count($valid_tickets) < 1 || !ctype_digit($experience) || (int)$experience >= (int)$age || !is_numeric($expected_ctc) || (float)$expected_ctc <= 0 || empty($industries)) {
        tp_flash_set((ctype_digit($experience) && ctype_digit($age) && (int)$experience >= (int)$age) ? 'Experience should be less than age.' : 'Please complete all compulsory steps.', 'err');
        tp_redirect('onboarding-seeker.php');
    }

    try {
        $preset = trim((string)($_POST['preset_avatar'] ?? ''));
        $photo = tp_upload('profile_photo', 'profiles', $uid);
        if ($photo) $photo_path = $photo['path'];
        elseif ($preset !== '' && in_array($preset, tp_preset_avatars(), true)) $photo_path = $preset;
        elseif (!$has_photo) { tp_flash_set('Upload your picture.', 'err'); tp_redirect('onboarding-seeker.php'); }

        $cv = tp_upload('resume', 'resumes', $uid);
        if ($cv) {
            $resume_path = $cv['path'];
            $cv_name = $cv['orig_name'];
            $resume_size = $cv['size'];
            $resume_date = $cv['date'];
        } elseif (!$has_cv) {
            tp_flash_set('Upload your CV.', 'err'); tp_redirect('onboarding-seeker.php');
        }
    } catch (RuntimeException $ex) {
        tp_flash_set($ex->getMessage(), 'err');
        tp_redirect('onboarding-seeker.php');
    }

    $lat_db = ($latitude !== '' && is_numeric($latitude)) ? (float)$latitude : 23.0225;
    $lng_db = ($longitude !== '' && is_numeric($longitude)) ? (float)$longitude : 72.5714;
    $pdo = tp_db();
    $pdo->beginTransaction();
    try {
        $pdo->prepare('UPDATE users SET full_name = :fn, role = "job_seeker", onboarding_completed = 1, updated_at = NOW() WHERE id = :uid')
            ->execute([':fn' => $full_name, ':uid' => $uid]);

        $pdo->prepare(
            'INSERT INTO seeker_profiles (user_id, age, nationality, city, latitude, longitude, qualification, experience, expected_ctc, employment_type, industry, industries_json, photo, resume, cv_name, resume_size, resume_date)
             VALUES (:uid, :age, :nat, :city, :lat, :lng, :qual, :exp, :ctc, :etype, :ind, :inds, :photo, :resume, :cvname, :rsize, :rdate)
             ON DUPLICATE KEY UPDATE age = VALUES(age), nationality = VALUES(nationality), city = VALUES(city), latitude = VALUES(latitude), longitude = VALUES(longitude),
             qualification = VALUES(qualification), experience = VALUES(experience), expected_ctc = VALUES(expected_ctc),
             employment_type = VALUES(employment_type), industry = VALUES(industry), industries_json = VALUES(industries_json),
             photo = VALUES(photo), resume = VALUES(resume), cv_name = VALUES(cv_name), resume_size = VALUES(resume_size), resume_date = VALUES(resume_date), updated_at = NOW()'
        )->execute([
            ':uid' => $uid, ':age' => (int)$age, ':nat' => $nationality, ':city' => $city,
            ':lat' => $lat_db, ':lng' => $lng_db, ':qual' => $qualification, ':exp' => $experience,
            ':ctc' => (float)$expected_ctc, ':etype' => $employment_type,
            ':ind' => $industries[0], ':inds' => json_encode($industries, JSON_UNESCAPED_UNICODE),
            ':photo' => $photo_path, ':resume' => $resume_path, ':cvname' => $cv_name,
            ':rsize' => $resume_size, ':rdate' => $resume_date,
        ]);

        // Save up to 5 tickets + optional PDF per ticket
        $pdo->prepare('DELETE FROM seeker_tickets WHERE user_id = :uid')->execute([':uid' => $uid]);
        $stTk = $pdo->prepare('INSERT INTO seeker_tickets (user_id, ticket_name, pdf_path, pdf_name) VALUES (?, ?, ?, ?)');
        for ($i = 0; $i < 5; $i++) {
            $tName = trim((string)($ticket_names[$i] ?? ''));
            if ($tName === '') continue;
            $tPdf = null; $tPdfName = null;
            if (!empty($_FILES['ticket_pdfs']['name'][$i]) && $_FILES['ticket_pdfs']['error'][$i] === UPLOAD_ERR_OK) {
                $_FILES['_tk_tmp'] = [
                    'name'     => $_FILES['ticket_pdfs']['name'][$i],
                    'type'     => $_FILES['ticket_pdfs']['type'][$i],
                    'tmp_name' => $_FILES['ticket_pdfs']['tmp_name'][$i],
                    'error'    => $_FILES['ticket_pdfs']['error'][$i],
                    'size'     => $_FILES['ticket_pdfs']['size'][$i],
                ];
                $up = tp_upload('_tk_tmp', 'tickets', $uid);
                if ($up) { $tPdf = $up['path']; $tPdfName = $up['orig_name']; }
            }
            $stTk->execute([$uid, $tName, $tPdf, $tPdfName]);
        }

        $pdo->commit();
        $_SESSION['tp_name'] = $full_name;
        $_SESSION['tp_active_role'] = 'job_seeker';
        $_SESSION['tp_role'] = 'job_seeker';
        $_SESSION['tp_onboarding_completed'] = 1;
        tp_flash_set('Job seeker profile created!', 'ok');
        tp_redirect('seeker-home.php');
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        throw $e;
    }
}

$flash = tp_flash_get();
$initials = strtoupper(substr(preg_replace('/[^A-Za-z]/', '', (string)$user['full_name']) ?: 'TP', 0, 2));
$has_photo = !empty($sp['photo']) && $sp['photo'] !== 'assets/img/user.svg';
$has_cv = !empty($sp['resume']);
$page_title = 'Job Seeker Setup | HireSwipe';
require dirname(__DIR__, 2) . '/includes/head.php';
?>
<body class="onboarding-page">
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<header class="nav"><div class="nav-in">
<a class="brand" href="index.php"><span class="logo"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg></span>Hire<b>Swipe</b></a>
<div class="nav-actions"><span class="avatar"><?= e($initials) ?></span><form method="post" action="logout.php" style="display:inline"><?= tp_csrf_field() ?><button type="submit" class="btn btn-ghost">Sign Out</button></form></div></div></header>
<main>
<div class="wrap onb-wide" style="max-width:620px">
  <div class="head"><span class="eyebrow" id="wlabel">Step 1 of 12</span><h1>Job Seeker Setup</h1><div class="wprog" style="height:6px;background:#e2e8f0;border-radius:99px;overflow:hidden;margin-top:.6rem"><div id="wbar" style="height:100%;width:8%;background:var(--brand);transition:width .25s"></div></div></div>
  <div class="card xl" style="max-width:none">
    <?php if($flash):?><div class="alert <?= e($flash['type']) ?>"><span><?= e($flash['msg']) ?></span></div><?php endif;?>
    <div id="werr" class="alert err" style="display:none"></div>
    <form method="post" action="onboarding-seeker.php" enctype="multipart/form-data" class="form" data-wizard="seeker" novalidate><?= tp_csrf_field() ?>

      <div class="wstep"><div class="field"><label>Your full name <span class="req">*</span></label><input name="full_name" value="<?= e($sp['full_name']) ?>" data-req="1" data-msg="Enter a valid name."></div></div>

      <div class="wstep" hidden><div class="field"><label>Your age <span class="req">*</span></label><input type="number" name="age" min="14" max="100" value="<?= e($sp['age']) ?>" placeholder="e.g. 24" data-req="1" data-msg="Enter a valid age."></div></div>

      <div class="wstep full-span" hidden>
        <div class="field"><label>Your location <span class="req">*</span></label><input name="city" value="<?= e($sp['city']) ?>" placeholder="City, State (or click map pin)" data-req="1" data-msg="Enter a valid location."></div>
        <div id="map-picker" style="height:220px;border-radius:12px;border:1px solid var(--line);margin-top:.5rem"></div>
        <small id="coords-text" class="hint" style="display:block;margin-top:.35rem"></small>
        <input type="hidden" id="lat-inp" name="latitude" value="<?= e($sp['latitude']) ?>">
        <input type="hidden" id="lng-inp" name="longitude" value="<?= e($sp['longitude']) ?>">
      </div>

      <div class="wstep" hidden><div class="field"><label>Nationality <span class="req">*</span></label><div class="nat-wrap" data-nat-picker><input name="nationality" value="<?= e($sp['nationality']) ?>" placeholder="Type nationality or country (e.g. India, UK, USA)" autocomplete="off" data-req="1" data-msg="Enter a valid nationality."><div class="nat-drop"></div></div></div></div>

      <div class="wstep" hidden><div class="field"><label>Highest qualification <span class="req">*</span></label><input name="qualification" value="<?= e($sp['qualification']) ?>" placeholder="e.g. B.Tech Computer Science" data-req="1" data-msg="Enter a valid qualification."></div></div>

      <div class="wstep full-span" hidden data-validate="tickets">
        <label style="font-weight:700;display:block;margin-bottom:.25rem">Work Licences / Certificates (Tickets) <span class="req">*</span></label>
        <small class="hint" style="display:block;margin-bottom:.6rem">Examples: Safety Card, Forklift Licence, First Aid. At least 1 required (up to 5, PDF optional).</small>
        <?php for ($i = 0; $i < 5; $i++): $tk = $sp['tickets'][$i] ?? null; ?>
          <div class="row" style="margin-bottom:.5rem">
            <input name="ticket_names[]" value="<?= e($tk['ticket_name'] ?? '') ?>" placeholder="Ticket <?= $i + 1 ?> (e.g. Safety Card)">
            <input type="file" name="ticket_pdfs[]" accept="application/pdf">
          </div>
        <?php endfor; ?>
      </div>

      <div class="wstep" hidden data-validate="experience"><div class="field"><label>Experience (whole years, must be less than age) <span class="req">*</span></label><input type="number" name="experience" min="0" value="<?= e(is_numeric($sp['experience']) ? $sp['experience'] : '0') ?>" data-req="1" data-msg="Enter a valid experience."></div></div>

      <div class="wstep" hidden><div class="field"><label>Expected salary <span class="req">*</span></label><input type="number" name="expected_ctc" min="1" value="<?= e($sp['expected_ctc']) ?>" placeholder="e.g. 45000" data-req="1" data-msg="Enter a valid salary."></div></div>

      <div class="wstep" hidden><div class="field"><label>Employment type <span class="req">*</span></label>
        <select name="employment_type" data-req="1" data-msg="Select employment type.">
          <?php foreach (tp_seeker_employment_types() as $et): ?>
            <option value="<?= e($et) ?>" <?= ($sp['employment_type'] ?? '') === $et ? 'selected' : '' ?>><?= e($et) ?></option>
          <?php endforeach; ?>
        </select>
      </div></div>

      <div class="wstep full-span" hidden data-validate="industries">
        <label style="font-weight:700;display:block;margin-bottom:.5rem">Industries you want to work in (select at least 1) <span class="req">*</span></label>
        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:.45rem;max-height:260px;overflow:auto;padding:.4rem;border:1px solid var(--line);border-radius:10px">
          <?php foreach (tp_industry_options() as $ind): ?>
            <label style="display:flex;align-items:center;gap:.45rem;font-size:.86rem"><input type="checkbox" name="industries[]" value="<?= e($ind) ?>" <?= in_array($ind, $sp['industries'] ?? [], true) ? 'checked' : '' ?>><span><?= e($ind) ?></span></label>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="wstep full-span" hidden>
        <div class="field"><label>Profile picture or choose a cute avatar <span class="req">*</span></label>
          <input type="file" id="crop-photo-input" name="profile_photo" accept="image/png,image/jpeg" capture="user" data-req="1" data-has-saved="<?= $has_photo ? '1' : '0' ?>" data-msg="Upload your picture or choose a cute avatar.">
          <input type="hidden" id="preset-avatar-input" name="preset_avatar" value="">
          <img id="crop-photo-preview" src="<?= $has_photo ? e($sp['photo']) : '' ?>" alt="Preview" style="width:96px;height:96px;object-fit:cover;border-radius:12px;margin-top:.5rem;<?= $has_photo ? '' : 'display:none' ?>">
          <span class="hint" style="display:block;margin-top:.5rem">Or pick a cute preset avatar:</span>
          <div class="avatar-grid">
            <?php foreach (tp_preset_avatars() as $av): ?>
              <button type="button" class="av-choice<?= ($sp['photo'] ?? '') === $av ? ' on' : '' ?>" data-avatar="<?= e($av) ?>"><img src="<?= e($av) ?>" alt="Cute avatar"></button>
            <?php endforeach; ?>
          </div>
        </div>
      </div>

      <div class="wstep full-span" hidden>
        <div class="field"><label>Upload your CV (PDF only) <span class="req">*</span></label>
          <input type="file" id="cv-pdf-input" name="resume" accept="application/pdf" data-req="1" data-has-saved="<?= $has_cv ? '1' : '0' ?>" data-msg="Upload your CV.">
          <small id="cv-pdf-meta" class="hint" style="display:block;margin-top:.4rem"><?= $has_cv ? e($sp['cv_name'] . ' (' . $sp['resume_size'] . ')') : 'PDF up to 5 MB.' ?></small>
        </div>
      </div>

      <div class="wactions" style="display:flex;justify-content:space-between;gap:.75rem;margin-top:1.25rem">
        <button type="button" id="wprev" class="btn btn-ghost">Back</button>
        <button type="button" id="wnext" class="btn btn-primary">Next</button>
        <button type="submit" id="wfinish" class="btn btn-primary" style="display:none">Finish setup</button>
      </div>
    </form>
  </div>
</div>
</main>
<script src="assets/js/wizard.js?v=8"></script>
</body></html>