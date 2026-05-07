<?php
require_once 'vendor/autoload.php';

\ = \Config\Database::connect();
echo 'Checking tanggal table for today...' . PHP_EOL;

\ = \->query('SELECT COUNT(*) as count FROM tanggal WHERE tanggal = CURDATE()');
\ = \->getRowArray();
echo 'Records for today in tanggal table: ' . \['count'] . PHP_EOL;

\ = \->query('SELECT COUNT(*) as count FROM tanggal');
\ = \->getRowArray();
echo 'Total records in tanggal table: ' . \['count'] . PHP_EOL;

\ = \->query('SELECT COUNT(*) as count FROM amaliah_records');
\ = \->getRowArray();
echo 'Total records in amaliah_records table: ' . \['count'] . PHP_EOL;

\ = \->query('SELECT t.tanggal, COUNT(ar.id) as record_count FROM tanggal t LEFT JOIN amaliah_records ar ON t.id = ar.id_tanggal WHERE t.tanggal = CURDATE() GROUP BY t.tanggal');
\ = \->getRowArray();
echo 'Records for today in amaliah_records: ' . (\ ? \['record_count'] : '0') . PHP_EOL;

