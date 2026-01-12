if($login_sukses){
    $_SESSION['login'] = true;

    if(isset($_SESSION['redirect_after_login'])){
        $tujuan = $_SESSION['redirect_after_login'];
        unset($_SESSION['redirect_after_login']);
        header("Location: $tujuan");
    } else {
        header("Location: home.php");
    }
    exit;
}

$_SESSION['login'] = true;

if(isset($_SESSION['redirect_after_login'])){
    header("Location: ".$_SESSION['redirect_after_login']);
    unset($_SESSION['redirect_after_login']);
} else {
    header("Location: index.php");
}
