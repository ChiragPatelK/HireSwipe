<?php
require_once dirname(__DIR__, 2) . '/includes/bootstrap.php';
$user = tp_require_seeker();
$uid = (int)$user['id'];
$sp = tp_get_seeker_profile_db($uid);
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim((string)($_POST['full_name'] ?? ''));
    $email     = strtolower(trim((string)($_POST['email'] ?? '')));
    $cc        = trim((string)($_POST['country_code'] ?? '+91'));
    $mobile    = preg_replace('/\D+/', '', trim((string)($_POST['mobile'] ?? '')));
    $dob       = trim((string)($_POST['dob'] ?? ''));
    $nat       = trim((string)($_POST['nationality'] ?? 'Indian'));
    $city      = trim((string)($_POST['city'] ?? ''));
    $qual      = trim((string)($_POST['qualification'] ?? ''));
    $exp       = trim((string)($_POST['experience'] ?? 'Fresher'));
    $ctc       = trim((string)($_POST['expected_ctc'] ?? ''));
    $emp_type  = trim((string)($_POST['employment_type'] ?? 'Full Time'));
    $ind       = trim((string)($_POST['industry'] ?? ''));
    $skills    = trim((string)($_POST['skills'] ?? ''));
    $bio       = trim((string)($_POST['bio'] ?? ''));

    if ($full_name === '' || strlen($full_name)>120) $errors['full_name'] = 'Full name is required.';
    if ($e1 = tp_val_email($email)) $errors['email'] = $e1;
    if ($e2 = tp_val_phone($cc,$mobile)) $errors['mobile'] = $e2;
    if ($dob!=='' && (!tp_valid_date($dob)||$dob>date('Y-m-d'))) $errors['dob']='Invalid date of birth.';
    if ($city === '') $errors['city'] = 'Current city is required.';
    if ($qual === '') $errors['qualification'] = 'Highest qualification is required.';

    if (empty($errors)) {
        $resume_name=$sp['resume'];$resume_size=$sp['resume_size'];$resume_date=$sp['resume_date'];$photo_path=$sp['photo'];
        $preset=trim((string)($_POST['preset_avatar']??''));
        try{
          $photo=tp_upload('profile_photo','profiles',$uid);
          if($photo)$photo_path=$photo['path'];
          elseif($preset!=='' && in_array($preset,tp_preset_avatars(),true))$photo_path=$preset;
          $cv=tp_upload('cv','resumes',$uid);if($cv){$resume_name=$cv['path'];$resume_size=$cv['size'];$resume_date=$cv['date'];}
        }catch(RuntimeException $ex){tp_flash_set($ex->getMessage(),'err');tp_redirect('seeker-edit-profile.php');}
        $pdo = tp_db();
        $pdo->beginTransaction();
        try {
            $pdo->prepare('UPDATE users SET full_name = :fn, email = :em, country_code = :cc, mobile = :mob, updated_at = NOW() WHERE id = :uid')
                ->execute([':fn' => $full_name, ':em' => $email, ':cc' => $cc ?: '+91', ':mob' => $mobile, ':uid' => $uid]);
            $ctc_db = ($ctc !== '' && is_numeric($ctc) && (float)$ctc >= 0) ? (float)$ctc : null;
            $dob_db = ($dob !== '') ? $dob : null;
            $pdo->prepare(
                'INSERT INTO seeker_profiles (user_id, dob, nationality, city, qualification, experience, expected_ctc, employment_type, industry, skills, bio, photo, resume, resume_size, resume_date)
                 VALUES (:uid, :dob, :nat, :city, :qual, :exp, :ctc, :etype, :ind, :skills, :bio, :photo, :resume, :rsize, :rdate)
                 ON DUPLICATE KEY UPDATE dob = VALUES(dob), nationality = VALUES(nationality), city = VALUES(city),
                 qualification = VALUES(qualification), experience = VALUES(experience), expected_ctc = VALUES(expected_ctc),
                 employment_type = VALUES(employment_type), industry = VALUES(industry), skills = VALUES(skills),
                 bio = VALUES(bio), photo = VALUES(photo), resume = VALUES(resume), resume_size = VALUES(resume_size), resume_date = VALUES(resume_date), updated_at = NOW()'
            )->execute([
                ':uid' => $uid, ':dob' => $dob_db, ':nat' => $nat ?: 'Indian', ':city' => $city,
                ':qual' => $qual, ':exp' => $exp, ':ctc' => $ctc_db, ':etype' => $emp_type,
                ':ind' => $ind ?: null, ':skills' => $skills ?: null, ':bio' => $bio ?: null,
                ':photo' => $photo_path, ':resume' => $resume_name,
                ':rsize' => $resume_size, ':rdate' => $resume_date,
            ]);
            $pdo->commit();
            $_SESSION['tp_name'] = $full_name;
            $msg = 'Profile updated successfully';
            if ($photo && !$cv) $msg = 'Profile picture updated successfully';
            elseif ($cv && !$photo) $msg = 'CV updated successfully';
            tp_flash_set($msg, 'ok');
            tp_redirect('seeker-profile.php');
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            $errors['db'] = 'Failed to save changes.';
        }
    }
}

$flash=tp_flash_get();
$page_title  = 'Edit profile | HireSwipe';
$extra_css   = ['assets/css/employer.css'];
require dirname(__DIR__, 2) . '/includes/head.php';
?>
<body class="emp" data-page="edit" data-role="seeker">
<div class="app">
<div class="topbar"><a class="iconbtn" href="seeker-profile.php" aria-label="Back"><?= tp_ic('back') ?></a><h1>Edit profile</h1></div>
<?php if($flash):?><div class="alert <?= e($flash['type']) ?>"><?= e($flash['msg']) ?></div><?php endif;?>
<?php foreach($errors as $error):?><div class="alert err"><?= e($error) ?></div><?php endforeach;?>
<form method="post" action="seeker-edit-profile.php" enctype="multipart/form-data" class="form" novalidate><?= tp_csrf_field() ?>
  <div class="field"><label>Change profile photo or pick a cute avatar</label>
    <input type="file" id="crop-photo-input" name="profile_photo" accept="image/png,image/jpeg,image/webp">
    <input type="hidden" id="preset-avatar-input" name="preset_avatar" value="">
    <div class="avatar-grid">
      <?php foreach (tp_preset_avatars() as $av): ?>
        <button type="button" class="av-choice<?= ($sp['photo'] ?? '') === $av ? ' on' : '' ?>" data-avatar="<?= e($av) ?>"><img src="<?= e($av) ?>" alt="Cute avatar"></button>
      <?php endforeach; ?>
    </div>
  </div><div class="sec-t">Personal details</div>
  <div class="ecard">
    <div class="field"><label>Full name <span class="req">*</span></label><input name="full_name" value="<?= e($_POST['full_name'] ?? $sp['full_name']) ?>" required><?php if (!empty($errors['full_name'])): ?><div class="ferr"><?= e($errors['full_name']) ?></div><?php endif; ?></div>
    <div class="field"><label>Email <span class="req">*</span></label><input type="email" name="email" value="<?= e($_POST['email'] ?? $sp['email']) ?>" required><?php if (!empty($errors['email'])): ?><div class="ferr"><?= e($errors['email']) ?></div><?php endif; ?></div>
    <div class="field"><label>Mobile <span class="req">*</span></label><div class="phone"><select name="country_code"><?php foreach (tp_country_codes() as $ccOpt): ?><option value="<?= e($ccOpt) ?>" <?= (($_POST['country_code'] ?? $sp['country_code'] ?? '+91') === $ccOpt) ? 'selected' : '' ?>><?= e($ccOpt) ?></option><?php endforeach; ?></select><input name="mobile" value="<?= e($_POST['mobile'] ?? $sp['mobile']) ?>" required></div><?php if (!empty($errors['mobile'])): ?><div class="ferr"><?= e($errors['mobile']) ?></div><?php endif; ?></div>
    <div class="field"><label>Date of birth</label><input type="date" name="dob" value="<?= e($_POST['dob'] ?? $sp['dob']) ?>"></div>
    <div class="field"><label>Nationality</label><div class="nat-wrap" data-nat-picker><input name="nationality" value="<?= e($_POST['nationality'] ?? $sp['nationality']) ?>" placeholder="Type nationality or country (e.g. India, UK, USA)" autocomplete="off"><div class="nat-drop"></div></div></div>
    <div class="field"><label>Current city <span class="req">*</span></label><select name="city" required><option value="">Select City / Location</option><?php foreach (tp_select_options_with_saved(tp_location_options(), (string)($_POST['city'] ?? $sp['city'])) as $locOpt): ?><option value="<?= e($locOpt) ?>" <?= (($_POST['city'] ?? $sp['city']) === $locOpt) ? 'selected' : '' ?>><?= e($locOpt) ?></option><?php endforeach; ?></select><?php if (!empty($errors['city'])): ?><div class="ferr"><?= e($errors['city']) ?></div><?php endif; ?></div>
  </div>
  <div class="sec-t">Education &amp; experience</div>
  <div class="ecard">
    <div class="field"><label>Highest qualification <span class="req">*</span></label><select name="qualification" required><option value="">Select Qualification</option><?php foreach (tp_select_options_with_saved(tp_qualification_options(), (string)($_POST['qualification'] ?? $sp['qualification'])) as $qOpt): ?><option value="<?= e($qOpt) ?>" <?= (($_POST['qualification'] ?? $sp['qualification']) === $qOpt) ? 'selected' : '' ?>><?= e($qOpt) ?></option><?php endforeach; ?></select><?php if (!empty($errors['qualification'])): ?><div class="ferr"><?= e($errors['qualification']) ?></div><?php endif; ?></div>
    <div class="field"><label>Experience</label><select name="experience"><?php foreach (tp_select_options_with_saved(tp_experience_options(), (string)($_POST['experience'] ?? $sp['experience'])) as $ex): ?><option value="<?= e($ex) ?>" <?= (($_POST['experience'] ?? $sp['experience']) === $ex) ? 'selected' : '' ?>><?= e($ex) ?></option><?php endforeach; ?></select></div>
  </div>
  <div class="sec-t">Career preferences</div>
  <div class="ecard">
    <div class="field"><label>Expected annual CTC</label><input type="number" name="expected_ctc" min="0" value="<?= e($_POST['expected_ctc'] ?? $sp['expected_ctc']) ?>"></div>
    <div class="field"><label>Employment type</label><select name="employment_type"><?php foreach (tp_select_options_with_saved(tp_employment_types(), (string)($_POST['employment_type'] ?? $sp['employment_type'])) as $et): ?><option value="<?= e($et) ?>" <?= (($_POST['employment_type'] ?? $sp['employment_type']) === $et) ? 'selected' : '' ?>><?= e($et) ?></option><?php endforeach; ?></select></div>
    <div class="field"><label>Target industry</label><select name="industry"><option value="">Select Industry</option><?php foreach (tp_select_options_with_saved(tp_industry_options(), (string)($_POST['industry'] ?? $sp['industry'])) as $indOpt): ?><option value="<?= e($indOpt) ?>" <?= (($_POST['industry'] ?? $sp['industry']) === $indOpt) ? 'selected' : '' ?>><?= e($indOpt) ?></option><?php endforeach; ?></select></div>
    <div class="field"><label>Skills</label><input name="skills" value="<?= e($_POST['skills'] ?? $sp['skills']) ?>"></div>
  </div>
  <div class="sec-t">About me &amp; Resume</div>
  <div class="ecard">
    <div class="field"><label>Professional summary</label><textarea name="bio" rows="3"><?= e($_POST['bio'] ?? $sp['bio']) ?></textarea></div>
    <div class="field"><label>Resume / CV (PDF, DOC, DOCX)</label><input type="file" name="cv" accept=".pdf,.doc,.docx"></div>
  </div>
  <div class="savebar"><a class="btn btn-ghost" href="seeker-profile.php" style="padding:.8rem">Cancel</a><button type="submit" class="btn btn-primary" style="padding:.8rem">Save changes</button></div>
</form>
</div>
<?php require dirname(__DIR__, 2) . '/includes/bnav.php'; ?>
<script src="assets/js/wizard.js?v=8"></script>
</body></html>
