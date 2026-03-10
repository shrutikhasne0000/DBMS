# Online Food Order System

A PHP-based online food ordering management system with menu management capabilities.

## Features

- **Menu Management**: Add, Edit, and Delete food items from the menu
- **Food Categories**: Organize items by category (Appetizers, Main Course, Desserts, Beverages, Soups, Salads)
- **Stock Management**: Track which items are in stock
- **Operations Logging**: Maintain a log of all database operations
- **Responsive Design**: Clean and user-friendly interface with orange/gold color scheme

## Database Setup

### Prerequisites
- MySQL Server running locally
- PHP 7.0 or higher
- Web server (Apache, Nginx, etc.)

### Installation

1. **Create the Database**:
   - Open phpMyAdmin or MySQL CLI
   - Import the `database_setup.sql` file:
     ```sql
     mysql -u root -p < database_setup.sql
     ```
   - Or manually create the `foodorderdb` database and run the SQL commands in `database_setup.sql`

2. **Configure Database Connection** (if needed):
   - Edit `db.php` if your MySQL credentials are different:
     ```php
     $conn = mysqli_connect("localhost","root","","foodorderdb");
     ```
   - Update `localhost`, `root`, and empty password as per your MySQL setup

3. **Place Files in Web Directory**:
   - Copy all PHP files to your web server's root directory (htdocs for Apache, www for others)

## File Structure

```
├── db.php              # Database connection
├── header.php          # HTML header and CSS styling
├── footer.php          # HTML footer
├── index.php           # Main dashboard - View all menu items
├── add.php             # Add new food items
├── edit.php            # Edit existing food items
├── delete.php          # Delete food items
├── update.php          # Backup update file (deprecated)
├── clear_log.php       # Clear operations log
├── database_setup.sql  # Database schema and sample data
└── README.md           # This file
```

## Usage

### Accessing the System
1. Open your browser and navigate to `http://localhost/index.php`

### Add a Food Item
1. Click on **"+ Add New Food Item"** button
2. Fill in the details:
   - **Item Name**: Name of the food item
   - **Category**: Select from dropdown (Appetizers, Main Course, etc.)
   - **Price**: Enter price in rupees
   - **Description**: Detailed description of the item
   - **Stock Status**: Check if item is available
3. Click **"Save"**

### Edit a Food Item
1. From the menu list, click **"Edit"** next to the item
2. Modify the details
3. Click **"Update"**

### Delete a Food Item
1. Click **"Delete"** next to the item (a confirmation dialog will appear)
2. Confirm to delete

### View Operations Log
- The main page displays a log of all INSERT, UPDATE, and DELETE operations
- Log file: `food_operations_log.txt`

## Database Schema

### menu_items Table
| Column | Type | Description |
|--------|------|-------------|
| id | INT | Primary Key (Auto-increment) |
| item_name | VARCHAR(100) | Name of the food item |
| category | VARCHAR(50) | Category of the item |
| price | DECIMAL(10,2) | Price in rupees |
| description | TEXT | Detailed description |
| in_stock | BOOLEAN | Availability status |
| created_at | TIMESTAMP | Creation timestamp |
| updated_at | TIMESTAMP | Last update timestamp |

### Sample Food Items (Pre-loaded)
- Butter Chicken - ₹350
- Paneer Tikka - ₹280
- Vegetable Biryani - ₹220
- Garlic Naan - ₹60
- Mango Lassi - ₹80
- Gulab Jamun - ₹120
- Tomato Soup - ₹100
- Garden Salad - ₹150
- Tandoori Chicken - ₹420
- Chocolate Cake - ₹180

## Future Enhancements

The database also includes tables for future implementation:
- **orders** table: Store customer orders
- **order_items** table: Track items in each order

To implement ordering functionality, you can:
1. Create a shopping cart page
2. Add order processing (add_order.php, process_order.php)
3. Add customer management features
4. Implement payment integration
5. Add order tracking system

## Security Notes

⚠️ **Important**: This system uses `real_escape_string()` for basic SQL injection prevention. For production use:
- Implement prepared statements with parameterized queries
- Add proper authentication and authorization
- Implement HTTPS for secure data transmission
- Validate all user inputs on both client and server side

## Troubleshooting

### Database Connection Error
- Ensure MySQL server is running
- Check if `foodorderdb` database exists
- Verify database credentials in `db.php`

### Files Not Found Error
- Ensure all files are in the correct directory
- Check file permissions
- Clear browser cache and reload

### 404 Error
- Make sure web server is properly configured
- Check file paths in links
- Verify `.php` files are executable

## Support & Contact

For issues or feature requests, please contact the development team.

## License

This project is provided as-is for educational purposes.
