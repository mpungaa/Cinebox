// CINEBOX Node.js Server
const express = require('express');
const bodyParser = require('body-parser');
const cors = require('cors');
const session = require('express-session');
const path = require('path');
const bcrypt = require('bcryptjs');
const { v4: uuidv4 } = require('uuid');
const multer = require('multer');
const fs = require('fs');
const { promisePool } = require('./db_config');

const app = express();
const PORT = 3000;

// Middleware
app.use(cors());
app.use(bodyParser.json());
app.use(bodyParser.urlencoded({ extended: true }));
app.use(express.static(__dirname));

// Session configuration
app.use(session({
    secret: 'cinebox-secret-key-2024',
    resave: false,
    saveUninitialized: true,
    cookie: { secure: false, maxAge: 24 * 60 * 60 * 1000 }
}));

// File upload configuration
const uploadDir = path.join(__dirname, 'uploads');
const thumbnailsDir = path.join(__dirname, 'uploads', 'thumbnails');

if (!fs.existsSync(uploadDir)) fs.mkdirSync(uploadDir, { recursive: true });
if (!fs.existsSync(thumbnailsDir)) fs.mkdirSync(thumbnailsDir, { recursive: true });

const storage = multer.diskStorage({
    destination: (req, file, cb) => {
        if (file.fieldname === 'thumbnail') {
            cb(null, thumbnailsDir);
        } else {
            cb(null, uploadDir);
        }
    },
    filename: (req, file, cb) => {
        const uniqueName = 'thumb_' + Date.now() + path.extname(file.originalname);
        cb(null, uniqueName);
    }
});

const upload = multer({ 
    storage: storage,
    limits: { fileSize: 10 * 1024 * 1024 },
    fileFilter: (req, file, cb) => {
        const allowedTypes = /jpeg|jpg|png|gif/;
        const extname = allowedTypes.test(path.extname(file.originalname).toLowerCase());
        const mimetype = allowedTypes.test(file.mimetype);
        if (extname && mimetype) {
            return cb(null, true);
        }
        cb(new Error('Only images are allowed for thumbnails'));
    }
});

// ==================== AUTHENTICATION ROUTES ====================

// Login API
app.post('/api/login', async (req, res) => {
    try {
        const { email, password } = req.body;
        
        if (!email || !password) {
            return res.json({ success: false, message: 'Username/email and password are required' });
        }

        // Check if input contains @ - treat as email, otherwise treat as username
        let query, params;
        if (email.includes('@')) {
            query = 'SELECT id, username, password_hash FROM users WHERE email = ? LIMIT 1';
            params = [email];
        } else {
            query = 'SELECT id, username, password_hash FROM users WHERE username = ? LIMIT 1';
            params = [email];
        }

        const [rows] = await promisePool.execute(query, params);
        
        if (rows.length === 0) {
            return res.json({ success: false, message: 'No account found' });
        }

        const user = rows[0];
        const isValidPassword = await bcrypt.compare(password, user.password_hash);
        
        if (isValidPassword) {
            req.session.user_id = user.id;
            req.session.username = user.username;
            return res.json({ success: true, message: 'Signed in' });
        } else {
            return res.json({ success: false, message: 'Incorrect credentials' });
        }
    } catch (error) {
        console.error('Login error:', error);
        res.json({ success: false, message: 'Server error. Please contact administrator.' });
    }
});

// Signup API
app.post('/api/signup', async (req, res) => {
    try {
        const { email, username, password } = req.body;
        
        // Validation
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(email)) {
            return res.json({ success: false, message: 'Invalid email' });
        }
        if (password.length < 8) {
            return res.json({ success: false, message: 'Password must be at least 8 characters' });
        }
        if (username.length < 3) {
            return res.json({ success: false, message: 'Username must be at least 3 characters' });
        }

        // Check existing user
        const [existing] = await promisePool.execute(
            'SELECT id FROM users WHERE email = ? OR username = ?',
            [email, username]
        );
        
        if (existing.length > 0) {
            return res.json({ success: false, message: 'Email or username already in use' });
        }

        // Hash password
        const hash = await bcrypt.hash(password, 10);
        
        // Insert user
        const [result] = await promisePool.execute(
            'INSERT INTO users (username, email, password_hash) VALUES (?, ?, ?)',
            [username, email, hash]
        );

        req.session.user_id = result.insertId;
        req.session.username = username;

        // Send welcome email (simulated - would need nodemailer for real emails)
        console.log(`Welcome email would be sent to: ${email}`);

        res.json({ success: true, message: 'Account created! Please login.' });
    } catch (error) {
        console.error('Signup error:', error);
        res.json({ success: false, message: 'Could not create account: ' + error.message });
    }
});

// Forgot Password API
app.post('/api/forgot-password', async (req, res) => {
    try {
        const { email } = req.body;
        
        if (!email || !email.includes('@')) {
            return res.json({ success: false, message: 'Please enter a valid email' });
        }

        // Check if user exists
        const [rows] = await promisePool.execute(
            'SELECT id, username FROM users WHERE email = ?',
            [email]
        );
        
        if (rows.length === 0) {
            return res.json({ success: false, message: 'No account found with this email' });
        }

        const user = rows[0];
        
        // Generate reset token
        const token = uuidv4();
        const expires = new Date(Date.now() + 60 * 60 * 1000); // 1 hour
        
        await promisePool.execute(
            'UPDATE users SET reset_token = ?, reset_expires = ? WHERE id = ?',
            [token, expires, user.id]
        );

        // In production, send email with reset link
        const resetLink = `http://localhost/cinebox.net/reset_password.html?token=${token}`;
        console.log(`Password reset link for ${email}: ${resetLink}`);

        res.json({ success: true, message: 'Password reset link sent to your email!' });
    } catch (error) {
        console.error('Forgot password error:', error);
        res.json({ success: false, message: 'Server error' });
    }
});

// Reset Password API
app.post('/api/reset-password', async (req, res) => {
    try {
        const { token, password } = req.body;
        
        if (!token || !password) {
            return res.json({ success: false, message: 'Invalid request' });
        }
        
        if (password.length < 8) {
            return res.json({ success: false, message: 'Password must be at least 8 characters' });
        }

        // Verify token
        const [rows] = await promisePool.execute(
            'SELECT id, username FROM users WHERE reset_token = ? AND reset_expires > NOW()',
            [token]
        );
        
        if (rows.length === 0) {
            return res.json({ success: false, message: 'Invalid or expired reset link' });
        }

        // Hash new password
        const hash = await bcrypt.hash(password, 10);
        
        await promisePool.execute(
            'UPDATE users SET password_hash = ?, reset_token = NULL, reset_expires = NULL WHERE id = ?',
            [hash, rows[0].id]
        );

        res.json({ success: true, message: 'Password reset successful!' });
    } catch (error) {
        console.error('Reset password error:', error);
        res.json({ success: false, message: 'Error resetting password' });
    }
});

// Verify Reset Token (for reset_password.html)
app.get('/api/verify-token', async (req, res) => {
    try {
        const { token } = req.query;
        
        if (!token) {
            return res.json({ valid: false, message: 'Invalid token' });
        }

        const [rows] = await promisePool.execute(
            'SELECT id, username FROM users WHERE reset_token = ? AND reset_expires > NOW()',
            [token]
        );
        
        if (rows.length === 0) {
            return res.json({ valid: false, message: 'Invalid or expired token' });
        }

        res.json({ valid: true, username: rows[0].username });
    } catch (error) {
        res.json({ valid: false, message: 'Server error' });
    }
});

// Logout
app.get('/api/logout', (req, res) => {
    req.session.destroy();
    res.json({ success: true, message: 'Logged out' });
});

// ==================== MOVIE ROUTES ====================

// Get all movies
app.get('/api/movies', async (req, res) => {
    try {
        const [movies] = await promisePool.execute(
            'SELECT id, title, description, file_path, thumbnail, category FROM movies ORDER BY id DESC'
        );
        
        // Add genre field for compatibility
        const formattedMovies = movies.map(movie => ({
            ...movie,
            genre: movie.category
        }));
        
        res.json(formattedMovies);
    } catch (error) {
        console.error('Get movies error:', error);
        res.json([]);
    }
});

// Upload movie
app.post('/api/upload', upload.single('thumbnail'), async (req, res) => {
    try {
        const { title, description, category, movie_url } = req.body;
        
        if (!title || !description || !category || !movie_url) {
            return res.json({ success: false, message: 'All fields are required' });
        }

        if (!req.file) {
            return res.json({ success: false, message: 'Please select a thumbnail image' });
        }

        const thumbnail_path = 'uploads/thumbnails/' + req.file.filename;
        
        const [result] = await promisePool.execute(
            'INSERT INTO movies (title, description, file_path, thumbnail, category) VALUES (?, ?, ?, ?, ?)',
            [title, description, movie_url, thumbnail_path, category]
        );

        res.json({ success: true, message: 'Movie uploaded successfully!' });
    } catch (error) {
        console.error('Upload error:', error);
        res.json({ success: false, message: 'Upload failed: ' + error.message });
    }
});

// ==================== USER MANAGEMENT ROUTES ====================

// Get all users
app.get('/api/users', async (req, res) => {
    try {
        const [users] = await promisePool.execute(
            'SELECT id, username, email, created_at FROM users'
        );
        
        res.json({ users: users, count: users.length });
    } catch (error) {
        console.error('Get users error:', error);
        res.json({ users: [], count: 0, error: 'Database error' });
    }
});

// Check session
app.get('/api/session', (req, res) => {
    if (req.session.user_id) {
        res.json({ loggedIn: true, username: req.session.username });
    } else {
        res.json({ loggedIn: false });
    }
});

// ==================== PAGE ROUTES ====================

// Serve reset_password.html
app.get('/reset_password.html', (req, res) => {
    res.sendFile(path.join(__dirname, 'reset_password.html'));
});

// Serve movies.html
app.get('/movies.html', (req, res) => {
    res.sendFile(path.join(__dirname, 'movies.html'));
});

// Serve all other static files
app.get('/', (req, res) => {
    res.sendFile(path.join(__dirname, 'index.html'));
});

// Catch-all for HTML pages
app.get('*.html', (req, res) => {
    const filePath = path.join(__dirname, req.path);
    if (fs.existsSync(filePath)) {
        res.sendFile(filePath);
    } else {
        res.status(404).send('Page not found');
    }
});

// Start server
app.listen(PORT, () => {
    console.log(`CINEBOX Server running on http://localhost:${PORT}`);
    console.log(`Open http://localhost:${PORT}/index.html in your browser`);
});

