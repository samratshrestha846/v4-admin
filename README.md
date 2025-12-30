<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://ditagtech.com.au/wp-content/uploads/2021/01/DIT-AgTECH-Logo-Head-2.png" width="400"></a></p>

[![Quality Gate Status](https://sonar.ditagtech.com/api/project_badges/measure?project=dit-technologies_v4-admin_AZEH7qtOksuPDo1fkUxD&metric=alert_status&token=sqb_1ede0bacb32a870b11508f0526f7d144f0a44918)](https://sonar.ditagtech.com/dashboard?id=dit-technologies_v4-admin_AZEH7qtOksuPDo1fkUxD)

## About v4-admin

V4 admin is admin control panel for usee website. This application serves RESTful APIs built on top of laravel
framework. The link to the technical resources used in this application are:

- [Laravel Framework](https://laravel.com/docs/8.x/installation).
- [API Documentation using Swagger](https://swagger.io/specification/)
  and [package](https://github.com/DarkaOnLine/L5-Swagger)
- Adopted [Repository Design Pattern](https://asperbrothers.com/blog/implement-repository-pattern-in-laravel/)
- [RESTful APIs](https://www.ibm.com/cloud/learn/rest-apis)

## Setup Application in local development machine

- Install [docker](https://www.docker.com/) in your machine
- This version of laravel comes with [sail](https://laravel.com/docs/8.x/sail) which abstracts setting up docker
  environment
- Clone this repo in your local machine
- Navigate to project root directory and run

```
  docker run --rm \
    -u "$(id -u):$(id -g)" \
    -v $(pwd):/opt \
    -w /opt \
    laravelsail/php83-composer:latest \
    composer install --ignore-platform-reqs
  ```

- And then
  ```vendor/bin/sail up ```
- Run ```sail artisan migrate``` to migrate database


New:

Db Setup :  We need two db at the moment. dit-auth-db where all authentication and user management data reside,
dit-db : application level database
- Create dit-auth-db and dit-db
  ```
  CREATE SCHEMA `dit-auth-db`;
  CREATE SCHEMA `dit-db`;
  ```

Application Setup: 
- Modify the host file on your machine:

    - If you are using WSL 2, open the host file located at `C:\Windows\System32\drivers\etc\hosts` in a text editor and add the following line:

        ```
        127.0.0.1 laravel.test
        ```

    - If you are using Linux, open the host file located at `/etc/hosts` in a text editor and add the following line:
        ```
        127.0.0.1 laravel.test
        ```
- copy [.env.example](.env.example) and place it as .env
- copy [docker-compose.examle](docker-compose.examle) to docker-compose.yml
- Run ``` docker network create dit-development_mysql-net ``` 
- Run ``` docker network connect dit-development_mysql-net db_container_name ```
- You have to run mysql in your local machine.
- Docker exec inside the workspace and navigate to v4-admin directory ``` docker compose exec --user=sail laravel.test bash ```
- Run ``` composer install ``` 
- For fresh setup Run ``` php artisan migrate --seed ``` if not look at Import DB Setup
- make sure you can see    INFO  Server running on [http://0.0.0.0:80].

Import DB Setup:
- Contact team member to get sql dumb from test env
- import sql in respective database using phpadmin or workbench.
- For dit-db, it is heavy in file size so following command might help
- Using docker mysql 
- ```docker exec -i <mysql-container-name> mysql -u root -p dit-db < /home/bibek/Downloads/mysql_backup_2025-03-20_20-50.sql```
- Using mysql in your local 
- ``` mysql -u <username> -p<password> dit-db < /path/to/sql/mysql_backup_2025-03-20_20-50.sql ```

if you face following error, make sure to remove first line from sql.
`
mysql: [Warning] Using a password on the command line interface can be insecure.
ERROR at line 1: Unknown command '\-'.

`

# SWAGGER ACCESS
open in browser ```http://localhost:8000/api/dit-documentation```

# Module Crud Generator
``` php artisan module:generate-all <Model> <Module Name>```

## Laravel

<p align="center">
<a href="https://travis-ci.org/laravel/framework"><img src="https://travis-ci.org/laravel/framework.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all
modern web application frameworks, making it a breeze to get started with the framework.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains over 1500 video
tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging
into our comprehensive video library.

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in
the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by
the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell
via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
# v4-admin
