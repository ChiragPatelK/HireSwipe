<?php
require_once dirname(__DIR__, 2) . '/includes/bootstrap.php';

$user = tp_require_auth();
if (($user['role'] ?? '') === 'admin') tp_redirect('admin-dashboard.php');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    tp_redirect_for_user($user);
}

$uid = (int)$user['id'];
$current = tp_active_role($user);
$target = $current === 'employer' ? 'job_seeker' : 'employer';

if ($target === 'employer') {
    if (tp_user_has_employer($uid)) {
        $_SESSION['tp_active_role'] = 'employer';
        $_SESSION['tp_role'] = 'employer';
        tp_flash_set('Switched to Employer profile.', 'ok');
        tp_redirect('employer-home.php');
    } else {
        tp_flash_set('Please create employer', 'err');
        tp_redirect('onboarding-employer.php');
    }
} else {
    if (tp_user_has_seeker($uid)) {
        $_SESSION['tp_active_role'] = 'job_seeker';
        $_SESSION['tp_role'] = 'job_seeker';
        tp_flash_set('Switched to Job Seeker profile.', 'ok');
        tp_redirect('seeker-home.php');
    } else {
        tp_flash_set('Please create employee', 'err');
        tp_redirect('onboarding-seeker.php');
    }
}
