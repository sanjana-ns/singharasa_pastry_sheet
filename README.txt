SINGHARASA PASTRY SHEET WEBSITE
Technology: HTML, Tailwind CSS, JavaScript, PHP, MySQL

REQUIREMENTS
- XAMPP (Apache and MySQL)
- PHP 8.0+ recommended
- MySQL / phpMyAdmin
- Internet connection for Tailwind CDN and Google Fonts during development

INSTALLATION
1. Copy the folder "singharasa_pastry_sheet" into:
   C:\xampp\htdocs\
2. Start Apache and MySQL from XAMPP Control Panel.
3. Open http://localhost/phpmyadmin
4. Choose Import and import:
   database/singharasa_db.sql
   The script creates the database singharasa_db and its tables.
5. Open config.php and update DB_USER / DB_PASS if your MySQL settings are different.
6. Open:
   http://localhost/singharasa_pastry_sheet/

CREATE THE OWNER ACCOUNT
For security, public registration creates customer accounts only.
1. Register a normal account using the website.
2. In phpMyAdmin, open singharasa_db > users > SQL.
3. Run this query, replacing the email with the account you registered:
   UPDATE users SET role='owner' WHERE email='your-email@example.com';
4. Log out and log in again. You will see the Owner Dashboard.

IMAGES
Place your supplied files in assets/images using these names:
- singharasa-header.webp (wide Singharasa logo/header image)
- pastry-hero.webp (homepage hero photo)
- pastry-sheet-product.webp (product listing / product section image)
You can replace these files at any time. Keep the same names or update the image paths in the PHP files.

IMPORTANT NOTES
- The product starts at Rs. 2,500.00 based on the MRP shown on the supplied packet photo. Confirm and update the actual selling price in Owner > Products before accepting orders.
- This starter records payment method choices; it does NOT connect to a bank/card payment gateway.
- Customers can collect from the shop. Highway bus dispatch is an arrangement request and must be confirmed with the shop.
- The inventory page lets the owner add/update quantities and shows a low-stock warning below the configured threshold (default 10).
- Tailwind is loaded from its CDN for easy setup. For a production deployment, build Tailwind locally and enable HTTPS.
- Before publishing online, configure a strong database password, HTTPS, backups, email notifications, and production security settings.

CURRENT FEATURES
- Customer registration and login
- Owner/customer role separation
- Product catalogue and shopping cart
- Checkout and order placement
- Order status management
- Printable receipt / Save as PDF
- Inventory and low-stock alerts
- Basic sales reports

DESIGN UPDATE
- Header uses the supplied wide Singharasa brand image at a larger size.
- Homepage hero uses the newly supplied puff pastry food photograph.
- Product card uses a close-up crop showing the actual unbaked pastry sheets.


NEW FEATURES: ORDER COMPLETION, STOCK DEDUCTION & CUSTOMER FEEDBACK

IMPORTANT FOR AN EXISTING WEBSITE DATABASE
1. Back up your singharasa_db database in phpMyAdmin (Export).
2. Open phpMyAdmin > singharasa_db > Import.
3. Import ONLY database/upgrade_stock_feedback.sql.
   Do NOT re-import singharasa_db.sql into an existing database.
4. Replace your existing website files with the files in this project ZIP.
5. Sign in as Owner and open Dashboard > Stock Management.

SET UP THE RECIPE BEFORE COMPLETING NEW ORDERS
1. Add the raw materials you use (for example Butter, Eggs, Sugar, Flour).
2. Use "Add received stock" whenever supplies arrive. This adds to the current balance.
3. In "Recipe setup", enter the REAL quantity of each raw material used to make ONE product pack (one 50-sheet pack).
4. Enter 0 for ingredients not used. Do not guess recipe amounts.
5. Save the recipe.

ORDER COMPLETION WORKFLOW
1. Customer places an order. Stock is NOT deducted at this point.
2. Owner changes status to Processing while preparing the order.
3. After preparation is finished, Owner selects Completed and saves.
4. The system checks the saved recipe and available stock, then deducts the required ingredients in one database transaction.
5. If stock is insufficient or the recipe is missing, the order is not marked Completed and the owner sees a clear warning.
6. A completed order is protected from a second deduction. The stock movement is recorded in Stock Transaction History.
7. Low-stock warning appears when the available quantity is below that item's configured threshold (default 10 in the item's unit).

CUSTOMER FEEDBACK
- A customer can submit one 1-to-5-star rating and a comment after their own order is Completed.
- Customers can see their submitted feedback under My Orders.
- Owner can read all feedback, average rating and customer comments from Dashboard > Customer Feedback.

IMPORTANT RECIPE NOTE
The owner must enter actual production quantities for one 50-sheet pack. The packet photo lists ingredients such as wheat flour, water, pastry margarine, sugar, vegetable fat and salt. Use the actual ingredients and quantities used by the business. Add any additional raw materials (e.g. margarine or salt) to Inventory if they are used. Eggs and butter should only be included in the recipe if the business actually uses them.
