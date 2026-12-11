<?php
$hash = password_hash("Student@123", PASSWORD_DEFAULT);
echo "<pre>INSERT INTO `users` (`username`, `password_hash`) VALUES ('student', '$hash');</pre>";