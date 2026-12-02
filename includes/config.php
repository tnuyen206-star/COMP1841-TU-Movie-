<?php
declare(strict_types=1);

const DB_HOST = 'localhost';
const DB_NAME = 'tu_movies';
const DB_USER = 'root';
const DB_PASS = '';
const SITE_NAME = 'TU';
const ADMIN_EMAIL = 'tnuyen206@gmail.com'; // Linked real Gmail of administrator

if (session_status() === PHP_SESSION_NONE) { session_start(); }
