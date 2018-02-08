<p style="text-align:center"><img src="https://rdev.me/docs/assets/images/mms-logo.png" title="Multipurpouse Managment System"></p>

## Requirements

- Apache or Nginx web server
- MySQL >= 5.7 or MariaDB >= 10.2
- PHP >= 7.1
    - OpenSSL PHP Extension
    - PDO PHP Extension
    - Mbstring PHP Extension
    - Tokenizer PHP Extension
    - XML PHP Extension
    - GD PHP Extension
    - Iconv PHP Extension
    - Json PHP Extension
    - Exif PHP Extension

## Installation

1. Clone git repository
    ```
    git clone git@rdev.me:rdev/mms.git .
    ```

2. Set git to ignore file mode changes (chmod)
    ```
    git config core.fileMode false
    ```

3. Configure permissions
    ```
    chmod -R 777 storage/
    chmod -R 777 bootstrap/cache/
    chmod 777 public/imagecache/
    chmod 777 public/uploads/
    ```

4. Create configuration file
    ```
    cp .env.example .env
    ```

5. Install composer dependencies
    ```
    composer install
    ```

6. Set the application key
    ```
    php artisan key:generate
    ```

7. Configure application by replacing default values in `.env` file:
    - application name and domain
    - database connection
    - cache and queue driver (if used)
    - mail driver and connection

8. Run database migrations for base application and installed modules
    ```
    php artisan migrate
    php artisan module:migrate
    ```

9. Run database seeds for base application and installed modules
    ```
    php artisan db:seed
    php artisan module:seed
    ```

10. Migrate grants for base application and installed modules
    ```
    php artisan mms:grants
    ```

11. Import translations from lang file into database
    ```
    php artisan mms:translation:import
    ```

## Configuration

### .env

- `APP_DOMAIN` - defines application main domain eg. `mms.dev` - default: `'localhost'`
- `APP_FRONTEND` - defines if application has frontend - default: `false`
- `APP_TRANSLATE` - defines if texts should be stored for translation - default: `true`

### Virtual Host
MMS requires Virtual Host ex. `mms.dev` with alias `admin.mms.dev`.
Virtual Host should be pointing at `public` directory located in application root.

`mms.dev` gives access to frontend of application.
`admin.mms.dev` gives access to backend of application.

#### Apache example

```
<VirtualHost *:80>
    DocumentRoot "/path/to/project/public/directory"
    ServerName mms.dev
    ServerAlias admin.mms.dev
</VirtualHost>
```

#### NGINX example

```
server {
    listen 80;
    root /path/to/project/public/directory;
    index index.php index.html index.htm;
    server_name mms.dev admin.mms.dev;
    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php(?:$|/) {
        fastcgi_split_path_info ^(.+\.php)(/.+)$;
        fastcgi_param PATH_INFO $fastcgi_path_info;
        fastcgi_pass unix:/run/php7.1-fpm.sock;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
        include fastcgi_params;
    }
}
```

