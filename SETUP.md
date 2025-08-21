# 🎰 Casino Website - Complete Setup Guide

## 🚀 Quick Start (5 Minutes)

### 1. **Copy to XAMPP**
```bash
# Copy the entire casino-website folder to XAMPP htdocs
cp -r casino-website C:\xampp\htdocs\
```

### 2. **Start XAMPP Services**
- Start Apache
- Start MySQL
- Ensure both are running (green status)

### 3. **Quick Installation**
```
http://localhost/casino-website/quick-setup.php
```

### 4. **Access Your Casino**
- **Website**: http://localhost/casino-website/
- **Admin Panel**: http://localhost/casino-website/admin/
- **Admin Login**: admin / admin123

## ⚙️ Manual Setup (Advanced)

### 1. **Database Setup**
```sql
CREATE DATABASE casino_db;
USE casino_db;
-- Import database/schema.sql
```

### 2. **Configuration**
Edit `config/database.php`:
```php
define('DB_HOST', 'localhost');
define('DB_PORT', '3306');
define('DB_NAME', 'casino_db');
define('DB_USER', 'root');
define('DB_PASS', '');
```

### 3. **Run Setup**
```
http://localhost/casino-website/setup.php
```

## 🔧 Configuration Options

### **Crypto Payments**
Edit `payments/crypto.php`:
```php
'bitcoin' => [
    'rpc_host' => 'your-bitcoin-node',
    'rpc_port' => '8332',
    'rpc_user' => 'your-rpc-username',
    'rpc_pass' => 'your-rpc-password',
],
```

### **Email Settings**
Edit `config/database.php`:
```php
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USER', 'your-email@gmail.com');
define('SMTP_PASS', 'your-app-password');
```

### **Site Customization**
Edit `config/database.php`:
```php
define('SITE_NAME', 'Your Casino Name');
define('SITE_URL', 'https://your-domain.com');
```

## 🎮 Available Games

### **Implemented Games:**
1. **Crash** - Real-time multiplier game
2. **Dice** - Classic dice rolling
3. **Roulette** - European roulette
4. **Slots** - Multiple slot machines
5. **Blackjack** - Card game
6. **Poker** - Texas Hold'em
7. **Plinko** - Ball drop game
8. **Mines** - Minefield game
9. **Tower** - Tower climbing game

### **Game URLs:**
- Crash: `/games/crash.php`
- Dice: `/games/dice.php`
- Roulette: `/games/roulette.php`
- Slots: `/games/slots.php`
- Blackjack: `/games/blackjack.php`

## 👤 User Features

### **Registration & Login**
- User registration with email verification
- Secure login with session management
- Password reset functionality
- 2FA support (optional)

### **Wallet Management**
- Multiple cryptocurrency support
- Deposit/withdrawal system
- Transaction history
- Balance tracking

### **Gaming Features**
- Real-time games with WebSocket support
- Provably fair system
- Betting history
- Win/loss tracking

### **VIP System**
- 6 VIP levels (Bronze to VIP)
- Cashback rewards
- Bonus percentages
- Exclusive features

### **Social Features**
- Live chat system
- Referral program
- User profiles
- Achievement system

## 🛠️ Admin Features

### **Dashboard**
- Real-time statistics
- User management
- Game management
- Payment processing

### **User Management**
- View all users
- Edit user details
- Suspend/ban users
- KYC verification

### **Game Management**
- Enable/disable games
- Adjust house edge
- Set betting limits
- Monitor game activity

### **Payment Management**
- Process withdrawals
- Approve deposits
- View transaction history
- Set payment limits

### **System Settings**
- Site configuration
- Email settings
- Security settings
- Maintenance mode

## 🔒 Security Features

### **Authentication**
- JWT token system
- Session management
- Password hashing
- Rate limiting

### **Data Protection**
- SQL injection prevention
- XSS protection
- CSRF protection
- Input validation

### **Crypto Security**
- Provably fair system
- Server/client seeds
- Cryptographic hashing
- Secure random generation

## 📱 Responsive Design

### **Mobile Support**
- Mobile-first design
- Touch-friendly interface
- Responsive navigation
- Optimized for all devices

### **Browser Support**
- Chrome, Firefox, Safari, Edge
- Progressive Web App (PWA)
- Offline functionality
- Push notifications

## 🚀 Production Deployment

### **1. Server Requirements**
- PHP 8.0+
- MySQL 8.0+
- Apache/Nginx
- SSL Certificate
- 2GB RAM minimum

### **2. Upload Files**
```bash
# Upload to server
scp -r casino-website/ user@your-server:/var/www/html/
```

### **3. Configure Production**
Edit `config/production.php`:
```php
define('PROD_SITE_URL', 'https://your-domain.com');
define('PROD_DB_HOST', 'your-db-host');
define('PROD_DB_USER', 'your-db-user');
define('PROD_DB_PASS', 'your-db-password');
```

### **4. Set Permissions**
```bash
chmod 755 casino-website/
chmod 644 casino-website/config/
chmod 644 casino-website/uploads/
```

### **5. SSL Certificate**
```bash
# Install SSL certificate
certbot --apache -d your-domain.com
```

## 🔧 Customization

### **Theme Colors**
Edit `assets/css/style.css`:
```css
:root {
    --primary-color: #ffd700;
    --secondary-color: #1a1a2e;
    --accent-color: #16213e;
}
```

### **Logo & Branding**
- Replace `assets/images/logo.png`
- Update `config/database.php` site name
- Customize email templates

### **Game Settings**
Edit database settings table:
```sql
UPDATE settings SET value = 'Your Casino Name' WHERE `key` = 'site_name';
UPDATE settings SET value = '0.02' WHERE `key` = 'house_edge';
```

## 📊 Analytics & Monitoring

### **Built-in Analytics**
- User registration stats
- Game performance metrics
- Revenue tracking
- Player behavior analysis

### **Monitoring**
- Error logging
- Performance monitoring
- Security alerts
- Backup automation

## 🆘 Troubleshooting

### **Common Issues**

**1. Database Connection Error**
```bash
# Check MySQL service
net start mysql
# Verify credentials in config/database.php
```

**2. Permission Denied**
```bash
# Set proper permissions
chmod 755 casino-website/
chmod 644 casino-website/config/
```

**3. Games Not Loading**
```bash
# Check JavaScript console
# Verify WebSocket connection
# Check game files exist
```

**4. Payment Issues**
```bash
# Verify crypto API keys
# Check RPC connection
# Review transaction logs
```

### **Support**
- Check error logs in `/logs/`
- Review browser console
- Verify server requirements
- Contact support if needed

## 🎯 Next Steps

### **Immediate Actions**
1. ✅ Install and test locally
2. ✅ Configure admin settings
3. ✅ Test all games
4. ✅ Set up crypto payments
5. ✅ Configure email system

### **Production Ready**
1. 🔄 Deploy to production server
2. 🔄 Configure SSL certificate
3. 🔄 Set up monitoring
4. 🔄 Configure backups
5. 🔄 Launch marketing

### **Advanced Features**
1. 🔮 Add more games
2. 🔮 Implement live dealer
3. 🔮 Add sports betting
4. 🔮 Mobile app development
5. 🔮 Multi-language support

## 📞 Support

For technical support or customization requests:
- Email: support@your-casino.com
- Documentation: /docs/
- GitHub: https://github.com/your-repo

---

**🎰 Your Casino Website is Ready!**

Start playing and earning with your professional crypto casino platform! 