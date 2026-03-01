const express = require("express");
const cors = require("cors");
const db = require("./db");

const app = express();
app.use(cors());
app.use(express.json());
app.use(express.urlencoded({ extended: true }));

/* Membership Apply */
app.post("/apply-membership", (req, res) => {
    const {
        full_name,
        email,
        phone,
        company,
        website,
        country,
        industry,
        services,
        description
    } = req.body;

    const sql = `
        INSERT INTO membership_applications
        (full_name, email, phone, company_name, company_website,
         country, industry, services_interested, business_description)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
    `;

    db.query(sql, [
        full_name,
        email,
        phone,
        company,
        website,
        country,
        industry,
        services,
        description
    ], (err) => {
        if (err) {
            return res.status(500).json({ message: "Error saving application" });
        }
        res.json({ message: "Application submitted successfully" });
    });
});

app.listen(5000, () => {
    console.log("Server running on port 5000");
});
