# NCloud Outbound Mailer Driver for Laravel

> **⚠️ 이 패키지는 더 이상 유지보수하지 않습니다 (abandoned).** 대신 [daworks/simple-n-easy-notification-service](https://github.com/Daworks/simple-n-easy-notification-service)를 사용하세요.
>
> ```bash
> composer require daworks/simple-n-easy-notification-service
> ```
>
> Ncloud Cloud Outbound Mailer가 Simple & Easy Notification Service(SENS)로 통합되어, 기존 v1 메일 API는 SENS로 이관된 프로젝트에서만 이관 후 12개월 동안 쓸 수 있습니다.
>
> **옮기는 방법**
>
> 1. 새 패키지를 설치합니다: `composer require daworks/simple-n-easy-notification-service`
> 2. 바로 이 드라이버를 제거합니다: `composer remove daworks/ncloud-outbound-mailer-driver`. 두 패키지가 같은 `ncloud` transport 이름을 쓰므로 함께 설치해 두면 안 됩니다. `config/mail.php`의 `'transport' => 'ncloud'` 설정은 그대로 씁니다.
> 3. `.env`에 `SENS_MAIL_SERVICE_ID`를 추가합니다. 인증키 이름도 `NCLOUD_AUTH_KEY` → `NCLOUD_ACCESS_KEY`, `NCLOUD_SERVICE_SECRET` → `NCLOUD_SECRET_KEY`로 바꿉니다.

이 패키지는 Laravel 프레임워크에서 NCloud Cloud Outbound Mailer를 사용할 수 있게 해주는 메일러 드라이버입니다.

## 버전 호환성

| Laravel 버전 | PHP 버전      | 패키지 버전 |
|-------------|---------------|------------|
| 9.x         | ^8.1          | ^1.0      |
| 10.x        | ^8.1 - ^8.2   | ^1.0      |
| 11.x        | ^8.2 - ^8.3   | ^1.0      |
| 12.x        | ^8.2 - ^8.4   | ^1.0      |
| 13.x        | ^8.3 - ^8.4   | ^1.2.1    |

## 요구사항

- PHP ^8.2|^8.3|^8.4
- Laravel ^9.0|^10.0|^11.0|^12.0|^13.0
- Symfony Mailer ^6.4|^7.0|^8.0
- Guzzle ^7.2|^8.0
- NCloud Cloud Outbound Mailer 서비스 계정

## 설치


```bash
composer require daworks/ncloud-outbound-mailer-driver "^1.0"
```

Laravel 13에서 Symfony 8·Guzzle 8과 함께 쓰려면 1.2.1 이상이 필요합니다(1.2.0 이하는 의존성 충돌로 설치되지 않습니다).


## 설정

1. 설정 파일을 발행합니다:

```bash
php artisan vendor:publish --tag=ncloud-mailer
```

또는
```bash
php artisan vendor:publish --provider="Daworks\NcloudCloudOutboundMailer\NcloudCloudOutboundMailerServiceProvider"
```

선택적으로 원하는 설정만 발행할 수 있습니다.
```bash
    # 설정 파일만 발행
    php artisan vendor:publish --tag=ncloud-mailer-config

    # 언어 파일만 발행
    php artisan vendor:publish --tag=ncloud-mailer-lang

    # 모든 파일 발행
    php artisan vendor:publish --tag=ncloud-mailer
```

2. `.env` 파일에 NCloud 인증 정보를 추가합니다:

```env
NCLOUD_AUTH_KEY=your-auth-key
NCLOUD_SERVICE_SECRET=your-service-secret
NCLOUD_MAIL_TIMEOUT=30
NCLOUD_MAIL_RETRIES=3
NCLOUD_MAIL_DEBUG=false
```

3. `config/mail.php`에 NCloud 메일러를 추가합니다:

```php
'mailers' => [
    'ncloud' => [
        'transport' => 'ncloud',
    ],
],
```


## 고급 설정

### 타임아웃 설정

API 요청 타임아웃을 설정할 수 있습니다:

```php
'timeout' => env('NCLOUD_MAIL_TIMEOUT', 30),
```

### 재시도 설정

실패한 요청에 대한 재시도 횟수를 설정할 수 있습니다:

```php
'retries' => env('NCLOUD_MAIL_RETRIES', 3),
```

## 문제 해결

### 로깅

디버그 모드를 활성화하여 상세한 로그를 확인할 수 있습니다:

```env
NCLOUD_MAIL_DEBUG=true
```

### 일반적인 문제

1. 인증 오류
   - AUTH_KEY와 SERVICE_SECRET이 올바르게 설정되었는지 확인하세요.

2. 첨부 파일 업로드 실패
   - 파일 크기 제한을 확인하세요.
   - 지원되는 파일 형식인지 확인하세요.

3. API 타임아웃
   - NCLOUD_MAIL_TIMEOUT 값을 조정해보세요.

## 테스트

패키지의 테스트를 실행하려면:

```bash
composer test
```

## 라이선스

MIT 라이선스 하에 배포됩니다. 자세한 내용은 [LICENSE](LICENSE) 파일을 참조하세요.

## 이전 버전 지원

Laravel 8.x 이하 버전을 사용하시는 경우 아래 링크를 참조하세요:

[https://github.com/Daworks/ncloud-mailer-for-laravel6to8](https://github.com/Daworks/ncloud-mailer-for-laravel6to8)
