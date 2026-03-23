const express = require("express");
const mysql = require("mysql2");

const app = express();
app.use(express.json());

const db = mysql.createConnection({
  host: "127.0.0.1",
  user: "root",
  password: "",
  database: "dbtecama",
  port: 3306
});

db.connect((err) => {
  if (err) {
    console.log("Gabim ne lidhje:", err);
  } else {
    console.log("U lidh me sukses me databazen!");
  }
});

app.get("/", (req, res) => {
  res.send("Serveri po punon!");
});

app.get("/pijet", (req, res) => {
  db.query("SELECT * FROM pijet", (err, results) => {
    if (err) {
      res.status(500).json(err);
    } else {
      res.json(results);
    }
  });
});

app.get("/ushqimi", (req, res) => {
  db.query("SELECT * FROM ushqimi", (err, results) => {
    if (err) {
      res.status(500).json(err);
    } else {
      res.json(results);
    }
  });
});

app.listen(3000, () => {
  console.log("Serveri po punon ne port 3000");
});