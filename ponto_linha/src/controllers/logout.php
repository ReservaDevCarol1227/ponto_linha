<?php
session_start();
session_unset();
session_destroy();

header("Location: /ponto_linha/public/index.html");
exit;