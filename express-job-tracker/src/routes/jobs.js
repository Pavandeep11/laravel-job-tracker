
const express = require("express");

const router = express.Router();

const authMiddleware = require("../middleware/auth");
const authorize = require("../middleware/authorize");

const {
    getJobs,
    createJob,
    deleteJob,
    updateJob,
    patchJob
} = require("../controllers/jobController");

router.get("/", authMiddleware, getJobs);

// Only admins can create jobs
router.post("/", authMiddleware, authorize("admin"), createJob);

// Only admins can delete jobs
router.delete("/:id", authMiddleware, authorize("admin"), deleteJob);

router.put("/:id", authMiddleware, authorize("admin"), updateJob);

router.patch("/:id", authMiddleware, authorize("admin"), patchJob);

module.exports = router;
