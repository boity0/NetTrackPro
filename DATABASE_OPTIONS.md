# NetTrackPro - Database Options

Your application uses PDO, so you can use multiple databases. Here are your options:

## 🎯 Option 1: SQLite (EASIEST - Recommended for Quick Start)

### Advantages:
- ✅ No installation required (built into PHP)
- ✅ No phpMyAdmin needed
- ✅ File-based (just one file)
- ✅ Perfect for development and academic projects
- ✅ Zero configuration

### Setup:
1. Rename `config/database_sqlite.php` to `config/database.php`
2. That's it! The database file will be created automatically

### How to Use:
```bash
# Just run your server - database is created automatically
php -S localhost:8000
```

The database file will be created at: `database/nettrackpro.db`

---

## 🐘 Option 2: MySQL (Current Setup)

### Advantages:
- ✅ Most popular
- ✅ Works with phpMyAdmin
- ✅ Good for production
- ✅ Widely supported

### Setup:
1. Keep current `config/database.php`
2. Import `database/schema.sql` via phpMyAdmin
3. Update credentials in `config/database.php`

### Access phpMyAdmin:
- XAMPP: http://localhost/phpmyadmin
- WAMP: http://localhost/phpmyadmin

---

## 🐘 Option 3: PostgreSQL (Advanced)

### Advantages:
- ✅ More powerful than MySQL
- ✅ Better for complex queries
- ✅ Advanced features
- ✅ Free and open-source

### Setup:
1. Install PostgreSQL from https://www.postgresql.org/download/
2. Rename `config/database_postgresql.php` to `config/database.php`
3. Import `database/schema_postgresql.sql`
4. Update credentials

---

## 🔄 How to Switch Databases

### To Switch to SQLite:
```bash
# Windows
copy config\database_sqlite.php config\database.php

# The database file will be created automatically when you run the app
```

### To Switch to PostgreSQL:
```bash
# Windows
copy config\database_postgresql.php config\database.php

# Then import the PostgreSQL schema
psql -U postgres -d nettrackpro -f database/schema_postgresql.sql
```

### To Switch Back to MySQL:
```bash
# Windows
copy config\database_mysql.php config\database.php

# Or just restore from your backup
```

---

## 📊 Comparison Table

| Feature | SQLite | MySQL | PostgreSQL |
|---------|--------|-------|------------|
| Installation | ✅ None | ⚠️ XAMPP/WAMP | ⚠️ Separate install |
| phpMyAdmin | ❌ No | ✅ Yes | ⚠️ pgAdmin |
| File-based | ✅ Yes | ❌ No | ❌ No |
| Best for | Development | Production | Enterprise |
| Setup time | 0 minutes | 5 minutes | 10 minutes |
| Academic projects | ✅ Perfect | ✅ Good | ✅ Good |

---

## 🚀 Quick Start Recommendation

**For your academic project, I recommend SQLite because:**

1. **Zero setup** - Just rename the file and run
2. **No phpMyAdmin needed** - Everything works automatically
3. **Portable** - Just one database file
4. **Easy to demo** - No server configuration needed
5. **Easy to backup** - Just copy the .db file

### Quick SQLite Setup:
```bash
# 1. Switch to SQLite
copy config\database_sqlite.php config\database.php

# 2. Run the server
php -S localhost:8000

# 3. Open browser
# http://localhost:8000/views/login.php

# Done! Database is created automatically
```

---

## 🔍 Viewing SQLite Database

You can view your SQLite database using:

1. **DB Browser for SQLite** (Free GUI)
   - Download: https://sqlitebrowser.org/
   - Open: `database/nettrackpro.db`

2. **VS Code Extension**
   - Install "SQLite Viewer" extension
   - Right-click `nettrackpro.db` → Open with SQLite Viewer

3. **Command Line**
   ```bash
   sqlite3 database/nettrackpro.db
   .tables
   SELECT * FROM users;
   ```

---

## 💡 My Recommendation

**Use SQLite for now** because:
- You can start immediately without any database setup
- No need to configure phpMyAdmin
- Perfect for development and testing
- Easy to demonstrate to lecturers
- You can always switch to MySQL later if needed

The code is exactly the same - only the connection string changes!
