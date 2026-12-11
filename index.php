<?php

trait AppUserAuthentication
{
    private string $appLogin = 'admin';
    private string $appPassword = 'qwerty123';

    public function authenticate(string $login, string $password): bool
    {
        return $login === $this->appLogin && $password === $this->appPassword;
    }
}

trait MobileUserAuthentication
{
    private string $mobileLogin = 'mobile_user';
    private string $mobilePassword = 'qwerty456';

    public function authenticate(string $login, string $password): bool
    {
        return $login === $this->mobileLogin && $password === $this->mobilePassword;
    }
}

class User
{
    use AppUserAuthentication, MobileUserAuthentication {
        AppUserAuthentication::authenticate insteadof MobileUserAuthentication;
        MobileUserAuthentication::authenticate as mobileAuth;
    }

    public function checkCredentials(string $login, string $password): void
    {
        if ($this->authenticate($login, $password)) {
            $this->printAuth('пользователь приложения');
        } elseif ($this->mobileAuth($login, $password)) {
            $this->printAuth('пользователь мобильного приложения');
        } else {
            $this->printAuth('неизвестный пользователь');
        }
    }

    private function printAuth(string $status): void
    {
        echo 'Пользователь авторизован как: ' . $status . PHP_EOL;
    }
}

function authorizeUser(string $login, string $password): void
{
    $user = new User();
    $user->checkCredentials($login, $password);
}

authorizeUser('admin', 'qwerty123');
authorizeUser('mobile_user', 'qwerty456');
authorizeUser('hacker', '12345');
