// Database Configuration for Node.js
const mysql = require('mysql2');

const dbConfig = {
    host: 'localhost',
    user: 'root',
    password: '',
    database: 'cinebox'
};

// Create connection pool
const pool = mysql.createPool({
    host: dbConfig.host,
    user: dbConfig.user,
    password: dbConfig.password,
    database: dbConfig.database,
    waitForConnections: true,
    connectionLimit: 10,
    queueLimit: 0
});

// Promise-based wrapper
const promisePool = pool.promise();

// Helper function to check database connection
async function checkDbConnection() {
    try {
        const connection = await promisePool.getConnection();
        connection.release();
        return { success: true };
    } catch (error) {
        return { success: false, error: error.message };
    }
}

module.exports = {
    pool,
    promisePool,
    checkDbConnection
};

