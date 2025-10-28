//RUN THIS SCRIPT ONCE TO INSERT YOUR ADMIN DETAILS 
<?php
require 'includes/db.php';//Calling db.php file that contains the dashboard details

$username = 'UsernameForLogin';//change this to the user name you want to use
$password = password_hash('PasswordForpanel', PASSWORD_BCRYPT);//change this --PasswordForpanel--- to the password you want to use
//NOTE Your Password is Encrypted instantly the script runs so be careful not to add wrong onces to avoid refreshing database

$stmt = $pdo->prepare("INSERT INTO admins (username, password) VALUES (?, ?)");//takes the input values and it inserts them to the database
$stmt->execute([$username, $password]);//helper for inserting

echo "Admin added!";//message for you to know if admin details has been added