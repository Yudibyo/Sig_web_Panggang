-- Update password admin jika sudah ada
-- Password: admin123

USE desa_panggang;

UPDATE users 
SET password = '$2y$10$Ja70EknDvh7meDZSzdDNZOHxBLsD9YwZNnfDtfp5Wd7Jk8OFJSjqS'
WHERE email = 'admin@panggang.desa.id';


