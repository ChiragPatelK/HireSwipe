<?php
/**
 * Development router for PHP's built-in server:
 *   php -S 127.0.0.1:8080 router.php
 */
$uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$staticFile = __DIR__ . $uri;

if ($uri !== '/' && is_file($staticFile) && pathinfo($staticFile, PATHINFO_EXTENSION) !== 'php') {
    return false;
}

$routes = [
    '/'                          => '/app/auth/login.php',
    '/index.php'                 => '/app/auth/login.php',
    '/signup.php'                => '/app/auth/signup.php',
    '/logout.php'                => '/app/auth/logout.php',
    '/forgot-password.php'       => '/app/auth/forgot-password.php',
    '/reset-password.php'        => '/app/auth/reset-password.php',
    '/onboarding.php'            => '/app/auth/onboarding.php',
    '/onboarding-employer.php'   => '/app/auth/onboarding-employer.php',
    '/onboarding-seeker.php'     => '/app/auth/onboarding-seeker.php',
    '/switch-role.php'           => '/app/auth/switch-role.php',
    '/employer-home.php'         => '/app/employer/home.php',
    '/employer-jobs.php'         => '/app/employer/jobs.php',
    '/employer-create-job.php'   => '/app/employer/create-job.php',
    '/employer-applicants.php'   => '/app/employer/applicants.php',
    '/employer-search.php'       => '/app/employer/search.php',
    '/employer-interviews.php'   => '/app/employer/interviews.php',
    '/employer-notifications.php'=> '/app/employer/notifications.php',
    '/employer-profile.php'      => '/app/employer/profile.php',
    '/employer-edit-profile.php' => '/app/employer/edit-profile.php',
    '/employer-report.php'       => '/app/employer/report.php',
    '/employer-settings.php'     => '/app/employer/settings.php',
    '/seeker-home.php'           => '/app/seeker/home.php',
    '/seeker-jobs.php'           => '/app/seeker/jobs.php',
    '/seeker-apply.php'          => '/app/seeker/apply.php',
    '/seeker-saved.php'          => '/app/seeker/saved.php',
    '/seeker-interviews.php'     => '/app/seeker/interviews.php',
    '/seeker-notifications.php'  => '/app/seeker/notifications.php',
    '/seeker-profile.php'        => '/app/seeker/profile.php',
    '/seeker-edit-profile.php'   => '/app/seeker/edit-profile.php',
    '/seeker-settings.php'       => '/app/seeker/settings.php',
    '/resume-download.php'       => '/app/seeker/resume-download.php',
    '/admin-dashboard.php'       => '/app/admin/dashboard.php',
    '/home.php'                  => '/app/shared/home.php',
    '/plans.php'                 => '/app/shared/plans.php',
];

if (isset($routes[$uri])) {
    require __DIR__ . $routes[$uri];
    return true;
}

http_response_code(404);
echo '404 Not Found';
