-- Elegance Salon: upgrade an existing installation for client login
USE `management`;
ALTER TABLE `users` MODIFY `role` ENUM('admin','receptionist','stylist','client') NOT NULL DEFAULT 'receptionist';
INSERT INTO `users` (`name`,`email`,`password`,`role`,`phone`,`status`)
SELECT 'Sara Ahmed','sara.ahmed@gmail.com','$2y$12$eBdAc/sAjktJ1gECL7EO.ejABMYGfoRTpIw74.nVLErhsv9TiC5pe','client','0345-1234567','Active'
WHERE NOT EXISTS (SELECT 1 FROM `users` WHERE `email`='sara.ahmed@gmail.com');
