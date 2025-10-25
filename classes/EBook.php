<?php
require_once "Book.php";
class EBook extends Book
{
    private $filesize;
    private $format;
    public function __construct($title, $author, $year, $filesize, $format)
    {
        parent::__construct($title, $author, $year);
        $this->filesize = $filesize;
        $this->format = $format;
    }
    public function getFileSize()
    {
        return $this->filesize;
    }
    public function getFormat()
    {
        return $this->format;
    }
    public function setFileSize($filesize)
    {
        $this->filesize = $filesize;
    }
    public function setFormat($format)
    {
        $this->format = $format;
    }
    public function getBookInfo()
    {
        parent::getBookInfo();
        echo "<strong>File size:</strong> {$this->filesize} MB<br>";
        echo "<strong>Format:</strong> {$this->format}<br><hr>";
    }
}
