<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('/admin/');
csrf_check();
logout();
redirect('/admin/');
