[![CI](https://github.com/layomoreno/laboratorio-7-cicd-barberia/actions/workflows/ci.yml/badge.svg?branch=main)](https://github.com/layomoreno/laboratorio-7-cicd-barberia/actions/workflows/ci.yml)

# Laboratorio 7 de CI/CD · Una Barbería Muy Chimbita

Copia académica de la aplicación Laravel con historial de Git. Las pruebas usan SQLite en memoria y una configuración de ejemplo.

## Pruebas

En una copia del laboratorio con PHP 8.3, Composer y SQLite, prepara el entorno y ejecuta la suite con el mismo comando de GitHub Actions.

```bash
composer install --no-interaction --prefer-dist
test -f .env || (cp .env.example .env && php artisan key:generate)
php artisan test
```
