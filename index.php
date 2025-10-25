<?php
require_once "./classes/Book.php";
require_once './classes/EBook.php';

$book1 = new Book('Basic PPHP', 'ABC John', 2023);
$ebook1 =  new EBook('Mastering PHP OOP', 'Sadge John', 2024, 5.2, 'PDF');

echo '<h2>Book Info</h2>';
$book1->getBookInfo();
echo '<h2>EBook Info</h2>';
$ebook1->getBookInfo();