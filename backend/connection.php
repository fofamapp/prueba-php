<?php

$pdo = new PDO("mysql:host=db;dbname=tareas;charset=utf8mb4", "dev","pruebaphp");

$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

