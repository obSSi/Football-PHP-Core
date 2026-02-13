<?php
use App\Routes\Web;
$web = new Web();
?><!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>TPFootball</title>
  <link rel="stylesheet" href="Public/css/style.css">
</head>
<body>
<header>
  <h1>TPFootball</h1>
  <?php $web->menu(); ?>
</header>
<main><br/><br/>
