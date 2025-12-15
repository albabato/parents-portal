<?php
session_start();
session_destroy();
header("Location: /system/frontend/public/index.html");
exit;



