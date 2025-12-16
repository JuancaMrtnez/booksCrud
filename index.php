<?php
// http://www.w3programmers.com/crud-with-php-oop-and-mvc-design-pattern/
// https://github.com/keefekwan/php_crud_mvc_oop

require_once 'controller/BookController.php';

$controller = new BookController();

$controller->handleRequest();
