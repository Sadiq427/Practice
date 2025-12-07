-- 


CREATE DATABASE sahil_property;
USE sahil_property;

CREATE TABLE users(
user_id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
user_name VARCHAR(50) NOT NULL,
user_email VARCHAR(20) NOT NULL,
user_password VARCHAR(100) NOT NULL,
user_phone VARCHAR(14) NOT NULL,
user_gender ENUM("Male", "Female", "Custom") NOT NULL,
user_status INT NOT NULL DEFAULT 0, 
forgot_password VARCHAR(50) NOT NULL,
user_thumbnail VARCHAR(50) NOT NULL DEFAULT "profile.png",
user_role ENUM("Admin", "user") NOT NULL DEFAULT "user",
verify_token VARCHAR(100) NULL,
is_verified_user INT NOT NULL DEFAULT 0,
user_created_at DATETIME NOT NULL DEFAULT  CURRENT_TIMESTAMP()

)