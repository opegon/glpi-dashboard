<?php

// Single layout since the 2.1.0 trim-down: the sidebar variant
// (index2.php) was removed along with the unused screens.
Session::checkLoginUser();

header('Location: index1.php');
exit;
