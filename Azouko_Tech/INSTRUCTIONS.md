# Azouko Tech - Complete System Instructions

## 🚀 System Overview

Azouko Tech is a comprehensive technology platform featuring:
- **Frontend**: Modern, responsive website with landing page, about, products, authentication, user dashboard, and admin dashboard
- **Backend**: PHP-based API with MySQL database
- **Features**: User management, product catalog, order processing, investment tracking, and admin controls

## 📋 Prerequisites

Before setting up the system, ensure you have:
- **XAMPP** (or similar local server stack) installed
- **PHP 7.4+** with PDO MySQL extension
- **MySQL 5.7+** or **MariaDB 10.2+**
- **Modern web browser** (Chrome, Firefox, Safari, Edge)
- **Text editor** (VS Code, Sublime Text, etc.)

## 🛠️ Installation & Setup

### Step 1: Database Setup

1. **Start XAMPP**:
   - Launch XAMPP Control Panel
   - Start Apache and MySQL services
   - Ensure both services show green status

2. **Create Database**:
   - Open phpMyAdmin (http://localhost/phpmyadmin)
   - Create new database named `azouko_tech`
   - Import the schema file: `backend/database/schema.sql`
   - Verify all tables are created successfully

3. **Verify Database Connection**:
   - Check `backend/config/database.php` has correct credentials
   - Default: username `root`, password `''` (empty)
   - Test connection by visiting `backend/test.php`

### Step 2: File Structure Verification

Ensure your project has this structure:
```
Azouko_Tech/
├── frontend/
│   ├── index.html (Landing page)
│   ├── pages/
│   │   ├── about.html
│   │   ├── products.html
│   │   ├── auth.html
│   │   ├── dashboard.html
│   │   └── admin.html
│   ├── css/
│   ├── js/
│   └── assets/
├── backend/
│   ├── config/
│   │   └── database.php
│   ├── models/
│   │   ├── User.php
│   │   ├── Product.php
│   │   ├── Order.php
│   │   └── Investment.php
│   ├── controllers/
│   │   └── AuthController.php
│   ├── api/
│   │   ├── auth.php
│   │   ├── products.php
│   │   ├── orders.php
│   │   └── investments.php
│   ├── database/
│   │   └── schema.sql
│   └── test.php
└── CHANGELOG.md
```

### Step 3: Server Configuration

1. **Place Project in XAMPP**:
   - Copy entire project to `C:\xampp\htdocs\Azouko_Tech\`
   - Or create virtual host for custom domain

2. **Set Permissions** (if on Linux/Mac):
   ```bash
   chmod 755 backend/
   chmod 644 backend/config/database.php
   ```

3. **Test Backend**:
   - Visit: `http://localhost/Azouko_Tech/backend/test.php`
   - Should show green checkmarks for all tests

## 🌐 Frontend Usage

### Landing Page (`index.html`)
- **Navigation**: Use header menu to access different sections
- **Language Toggle**: Switch between English and French
- **Responsive Design**: Automatically adapts to mobile/desktop
- **Animations**: Scroll-triggered animations using GSAP

### About Page (`pages/about.html`)
- **Company Story**: Learn about Azouko Tech's journey
- **Team Section**: View team members and roles
- **Gallery**: Browse company photos with futuristic borders
- **Timeline**: Company milestones and achievements

### Products Page (`pages/products.html`)
- **3D Viewers**: Interactive product visualization
- **Categories**: Browse by drone, Arduino, electronics, etc.
- **Search**: Find specific products
- **Comparison**: Compare product features

### Authentication (`pages/auth.html`)
- **Login**: Existing user access
- **Registration**: New user signup
- **Social Login**: Google, Facebook integration (configured)
- **Password Reset**: Forgot password functionality

### User Dashboard (`pages/dashboard.html`)
- **Notifications**: View system announcements
- **Orders**: Track order status and history
- **Profile**: Update personal information
- **Support**: Contact and donation options

### Admin Dashboard (`pages/admin.html`)
- **Statistics**: Overview of system metrics
- **User Management**: View and manage users
- **Order Management**: Process and track orders
- **Investment Tracking**: Monitor funding progress
- **Announcements**: Create and manage system notices

## 🔌 Backend API Usage

### Authentication Endpoints

#### User Registration
```javascript
POST /backend/api/auth.php
{
  "action": "register",
  "username": "john_doe",
  "email": "john@example.com",
  "password": "secure123",
  "first_name": "John",
  "last_name": "Doe"
}
```

#### User Login
```javascript
POST /backend/api/auth.php
{
  "action": "login",
  "email": "john@example.com",
  "password": "secure123"
}
```

### Product Endpoints

#### Get All Products
```javascript
GET /backend/api/products.php?limit=20&offset=0
```

#### Get Featured Products
```javascript
GET /backend/api/products.php?action=featured&limit=6
```

#### Search Products
```javascript
GET /backend/api/products.php?action=search&q=drone&limit=20
```

#### Create Product (Admin)
```javascript
POST /backend/api/products.php
{
  "name": "Drone X2 Pro",
  "description": "Advanced drone with 4K camera",
  "category": "drones",
  "price": 399.99,
  "stock_quantity": 25
}
```

### Order Endpoints

#### Create Order
```javascript
POST /backend/api/orders.php
{
  "user_id": 1,
  "items": [
    {
      "product_id": 1,
      "product_name": "Drone X1 Pro",
      "quantity": 1,
      "unit_price": 299.99,
      "total_price": 299.99
    }
  ],
  "shipping_address": "123 Main St, City, Country",
  "payment_method": "paypal"
}
```

#### Get User Orders
```javascript
GET /backend/api/orders.php?action=user_orders&user_id=1&limit=20
```

### Investment Endpoints

#### Create Investment
```javascript
POST /backend/api/investments.php
{
  "investor_name": "Jane Smith",
  "investor_email": "jane@example.com",
  "amount": 1000.00,
  "type": "investment",
  "payment_method": "paypal"
}
```

#### Get Investment Progress
```javascript
GET /backend/api/investments.php?action=progress
```

## 🎨 Customization

### Brand Colors
Update CSS variables in `frontend/css/styles.css`:
```css
:root {
  --primary-color: #667EEA;
  --secondary-color: #764BA2;
  --accent-color: #F093FB;
  --text-color: #2D3748;
  --background-color: #F7FAFC;
}
```

### Content Updates
- **Text**: Edit HTML files directly
- **Images**: Replace files in `frontend/assets/`
- **Products**: Use admin dashboard or edit database
- **Settings**: Update `backend/database/schema.sql` default values

### Language Support
- **English**: Default language
- **French**: Toggle with language button
- **Add More**: Extend `en-text` and `fr-text` spans

## 🔒 Security Features

### User Authentication
- **Password Hashing**: Bcrypt encryption
- **Session Management**: Secure PHP sessions
- **Role-Based Access**: User, Admin, Moderator roles
- **Input Validation**: Server-side data validation

### Database Security
- **Prepared Statements**: SQL injection prevention
- **Input Sanitization**: XSS protection
- **Error Logging**: Security event tracking

## 📱 Mobile Optimization

### Responsive Design
- **Breakpoints**: Mobile, tablet, desktop
- **Touch-Friendly**: Optimized for mobile interaction
- **Performance**: Optimized images and animations
- **Progressive Web App**: Installable on mobile devices

## 🚀 Performance Optimization

### Frontend
- **Image Optimization**: WebP format support
- **CSS/JS Minification**: Reduced file sizes
- **Lazy Loading**: Images load on scroll
- **CDN Ready**: Optimized for content delivery

### Backend
- **Database Indexing**: Optimized queries
- **Caching**: Session and data caching
- **Compression**: Gzip compression enabled
- **Connection Pooling**: Efficient database connections

## 🐛 Troubleshooting

### Common Issues

#### Database Connection Failed
- Check XAMPP MySQL service is running
- Verify database credentials in `backend/config/database.php`
- Ensure database `azouko_tech` exists

#### Frontend Not Loading
- Check Apache service is running
- Verify file permissions
- Check browser console for JavaScript errors

#### API Endpoints Not Working
- Verify PHP PDO extension is enabled
- Check file paths and includes
- Review error logs in XAMPP

#### Images Not Displaying
- Check file paths in HTML
- Verify image files exist in assets folder
- Check file permissions

### Debug Mode
Enable error reporting in PHP:
```php
error_reporting(E_ALL);
ini_set('display_errors', 1);
```

### Log Files
Check XAMPP logs:
- Apache: `C:\xampp\apache\logs\`
- MySQL: `C:\xampp\mysql\data\`

## 📈 System Monitoring

### Health Checks
- **Backend Test**: `http://localhost/Azouko_Tech/backend/test.php`
- **Database Status**: Check phpMyAdmin
- **API Endpoints**: Test with Postman or browser

### Performance Metrics
- **Page Load Times**: Browser developer tools
- **Database Queries**: MySQL slow query log
- **Memory Usage**: PHP memory limit settings

## 🔄 Updates & Maintenance

### Regular Tasks
- **Database Backups**: Export schema and data
- **Security Updates**: Keep PHP and MySQL updated
- **Content Updates**: Regular product and announcement updates
- **Performance Monitoring**: Check system metrics

### Backup Strategy
```bash
# Database backup
mysqldump -u root -p azouko_tech > backup_$(date +%Y%m%d).sql

# File backup
tar -czf frontend_backup_$(date +%Y%m%d).tar.gz frontend/
```

## 📞 Support & Resources

### Documentation
- **API Reference**: This document
- **Database Schema**: `backend/database/schema.sql`
- **Code Comments**: Inline documentation in all files

### Development Tools
- **VS Code Extensions**: PHP, HTML, CSS, JavaScript
- **Browser Tools**: Developer console, network tab
- **API Testing**: Postman, Insomnia

### Community
- **GitHub**: Source code repository
- **Issues**: Bug reports and feature requests
- **Discussions**: Community support forum

## 🎯 Next Steps

### Immediate Actions
1. ✅ Set up XAMPP and database
2. ✅ Test backend functionality
3. ✅ Verify frontend display
4. ✅ Test user registration/login

### Future Enhancements
- [ ] Payment gateway integration (PayPal, Orange Money, MTN)
- [ ] Email notification system
- [ ] Advanced analytics dashboard
- [ ] Mobile app development
- [ ] Multi-language expansion
- [ ] Advanced security features

### Business Integration
- [ ] Inventory management system
- [ ] Customer relationship management
- [ ] Financial reporting tools
- [ ] Marketing automation
- [ ] E-commerce features

---

**System Version**: 1.0.0  
**Last Updated**: December 2024  
**Maintained By**: Azouko Tech Development Team

For additional support, contact: support@azouko.tech 