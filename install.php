<?php

require_once 'lib/common.php';
require_once 'lib/install.php';
require_once 'lib/twig-bootstrap.php';

// We store stuff in the session, to survive the redirect to self
startSession();

// Only run the installer when we're responding to the form
if ($_POST){
    if(hash_equals($_POST['csrfToken'], $_SESSION['csrf'])){
        //Here's the install
        $pdo = getPDO();
        list($rowCounts, $error) = installBlog($pdo);

        $password = '';
        if(!$error){
            $username = 'admin';
            list($password, $error) = createUser($pdo, $username);
        }

        $_SESSION['count'] = $rowCounts;
        $_SESSION['error'] = $error;
        $_SESSION['username'] = $username;
        $_SESSION['password'] = $password;
        $_SESSION['try-install'] = true;

        // ... and here we redirect from POST to GET
        redirectAndExit('install');
    }
}

// Let's see if we've just installed
$attempted = false;
if (isset($_SESSION['try-install'])){
    $attempted = true;
    $count = $_SESSION['count'];
    $error = $_SESSION['error'];
    $username = $_SESSION['username'];
    $password = $_SESSION['password'];

    // Unset session variables, so we only report the install/failure once
    unset($_SESSION['count']);
    unset($_SESSION['error']);
    unset($_SESSION['username']);
    unset($_SESSION['password']);
    unset($_SESSION['try-install']);
}

echo $twig->render('install.twig', [
    'attempted' => $attempted,
    'error' => $error ?? null,
    'username' => $username ?? null,
    'password' => $password ?? null,
    'csrf' => $_SESSION['csrf'],
]);

?>