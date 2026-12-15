
// let jobs = [
//     {
//         id: 1,
//         title: "PHP Developer",
//         company: "ABC Company"
//     },
//     {
//         id: 2,
//         title: "React Developer",
//         company: "XYZ Company"
//     }
// ];
const pool = require("../config/db");
exports.getJobs = async(req, res) => {
    try {
        const result = await pool.query(
            "SELECT * FROM jobs ORDER BY id ASC"
        );
        return res.status(200).json({
            success: true,
            data: result.rows,
            message: "Jobs fetched successfully"
        });

    } catch (error) {
        console.error("Get jobs error:", error.message);

        return res.status(500).json({
            success: false,
            message: "Failed to fetch jobs"
        });
    }
};


exports.createJob = async (req, res) => {
    try {
        const { title, company, location } = req.body;

        if (!title || !company) {
            return res.status(400).json({
                success: false,
                message: "Title and company are required"
            });
        }

        const result = await pool.query(
            `INSERT INTO jobs (title, company, location)
             VALUES ($1, $2, $3)
             RETURNING *`,
            [title, company, location || null]
        );

        return res.status(201).json({
            success: true,
            data: result.rows[0],
            message: "Job created successfully"
        });

    } catch (error) {
        console.error("Create job error:", error.message);

        return res.status(500).json({
            success: false,
            message: error.message
        });
    }
};


exports.updateJob = async (req, res) => {
    try {
        const { id } = req.params;
        const { title, company, location } = req.body;

        if (!title || !company) {
            return res.status(400).json({
                success: false,
                message: "Title and company are required"
            });
        }

        const result = await pool.query(
            `UPDATE jobs
             SET title = $1, company = $2, location = $3
             WHERE id = $4
             RETURNING *`,
            [title, company, location || null, id]
        );

        if (result.rows.length === 0) {
            return res.status(404).json({
                success: false,
                message: "Job not found"
            });
        }

        return res.status(200).json({
            success: true,
            data: result.rows[0],
            message: "Job updated successfully"
        });

    } catch (error) {
        console.error(error.message);

        return res.status(500).json({
            success: false,
            message: "Failed to update job"
        });
    }
};




exports.patchJob = async (req, res) => {
    try {
        const { id } = req.params;
        const { title, company, location } = req.body;

        const allowedFields = ["title", "company", "location"];

        const updates = Object.keys(req.body);

        if (
            updates.length === 0 ||
            !updates.every(field => allowedFields.includes(field))
        ) {
            return res.status(400).json({
                success: false,
                message: "Invalid or empty update"
            });
        }

        const values = [];
        const setClauses = [];

        updates.forEach((field, index) => {
            values.push(req.body[field]);
            setClauses.push(`${field} = $${index + 1}`);
        });

        values.push(id);

        const query = `
            UPDATE jobs
            SET ${setClauses.join(", ")}
            WHERE id = $${values.length}
            RETURNING *
        `;

        const result = await pool.query(query, values);

        if (result.rows.length === 0) {
            return res.status(404).json({
                success: false,
                message: "Job not found"
            });
        }

        return res.status(200).json({
            success: true,
            data: result.rows[0],
            message: "Job partially updated successfully"
        });

    } catch (error) {
        console.error(error.message);

        return res.status(500).json({
            success: false,
            message: "Failed to update job"
        });
    }
};



exports.deleteJob = async (req, res) => {
    try {
        const { id } = req.params;

        const result = await pool.query(
            `DELETE FROM jobs
             WHERE id = $1
             RETURNING *`,
            [id]
        );

        if (result.rows.length === 0) {
            return res.status(404).json({
                success: false,
                message: "Job not found"
            });
        }

        return res.status(200).json({
            success: true,
            data: result.rows[0],
            message: "Job deleted successfully"
        });

    } catch (error) {
        console.error("Delete job error:", error.message);

        return res.status(500).json({
            success: false,
            message: "Failed to delete job"
        });
    }
};

