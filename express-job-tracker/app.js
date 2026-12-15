const express = require("express");

const logger = require("./src/middleware/logger");
const errorHandler = require("./src/middleware/errorHandler");
const authRoutes = require("./src/routes/authRoutes");
const jobsRoutes = require("./src/routes/jobs");


/*
JSON middleware.
Logger middleware.
Routes.
Error handler. 
*/

const app = express();

// Built-in middleware
app.use(express.json());

// Custom middleware
app.use(logger);

app.get("/", (req, res) => {
    res.json({
        success: true,
        message: "Express Job Tracker API is running"
    });
});

// Routes
app.use("/api/jobs", jobsRoutes);

app.use("/api/auth", authRoutes);
// Error handler, always after routes
app.use(errorHandler);

module.exports = app;