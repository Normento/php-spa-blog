<?php

use PhpSPA\App;
use PhpSPA\Compression\Compressor;

(new App(require 'layout/Layout.php'))
   ->attach(require 'pages/HomePage.php')
   ->attach(require 'pages/BlogPage.php')
   ->attach(require 'pages/ArticlePage.php')
   ->attach(require 'pages/AboutPage.php')
   ->attach(require 'pages/ContactPage.php')

   ->compression(Compressor::LEVEL_AGGRESSIVE)

   ->defaultTargetID('app')
   ->run();

// --- NO ROUTES FOUND ---
echo '404 Not Found';