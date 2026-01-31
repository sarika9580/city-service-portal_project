CITY SERVICE FINDER PORTAL (PHP + MySQL)

HOW TO RUN (XAMPP):
1) Copy the 'city-service-finder' folder into: C:\xampp\htdocs\
2) Start Apache and MySQL from XAMPP Control Panel.
3) Open http://localhost/phpmyadmin
4) Import database.sql (choose file: city-service-finder/database.sql). This creates DB and seed data.
5) Visit the site: http://localhost/city-service-finder/index.php

DEFAULT ADMIN LOGIN:
Email: admin@city.com
Password: admin123

FEATURES:
- Search by city and category
- Service detail page
- User registration/login (for demo)
- Admin panel (add/edit/delete categories & services)

FOLDERS:
- /admin : admin panel pages
- /includes : header/footer
- /assets : CSS

TIP:
- Change DB creds in config.php if needed.
- Update sample data with your city (e.g., Basti).
- For production, secure admin routes further and validate inputs.
