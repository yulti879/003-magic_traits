<?php

trait MobileUserAuthentication {
    private $mobileLogin = 'mobile_user';
    private $mobilePassword = 'qwerty';
    
    public function authenticate($login, $password): bool {
        if ($login === $this->mobileLogin && $password === $this->mobilePassword) {
            echo "Пользователь мобильного приложения успешно авторизован!\n";
            return true;
        }
        return false;
    }
}