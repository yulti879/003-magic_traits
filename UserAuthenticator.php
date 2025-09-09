<?php

require_once 'Traits/AppUserAuthentication.php';
require_once 'Traits/MobileUserAuthentication.php';

class UserAuthenticator {
    use AppUserAuthentication, MobileUserAuthentication {
        AppUserAuthentication::authenticate insteadof MobileUserAuthentication;
        MobileUserAuthentication::authenticate as authenticateMobile;
    }
    
    public function checkAuthentication($login, $password): string {
    if ($this->authenticate($login, $password)) {
        return 'app_user';
    }
    
    if ($this->authenticateMobile($login, $password)) {
        return 'mobile_user';
    }
    
    echo "Ошибка авторизации! Неверные логин или пароль.\n";
    return 'unauthorized';        
    }
}