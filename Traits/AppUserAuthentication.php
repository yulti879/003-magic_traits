<?php

trait AppUserAuthentication {
    private $appLogin = 'user';
    private $appPassword = '12345';
    
    public function authenticate($login, $password): bool {
        if ($login === $this->appLogin && $password === $this->appPassword) {
            echo "Пользователь приложения успешно авторизован!\n";
            return true;
        }
        return false;
    }
}