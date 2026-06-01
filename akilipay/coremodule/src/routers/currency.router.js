const express = require("express");
const router = express.Router();
const { createCurrency, updateCurrency, getCurrencyById, getAllCurrency, deleteCurrency, activeOrDesactiveCurrency } = require("../controllers/currency/currency.controller");

router.post("/create-currency", createCurrency);
router.post("/update-currency", updateCurrency);
router.get("/get-all-currency", getAllCurrency);
router.get("/get-currency-by-id/:id", getCurrencyById);
router.get("/delete-currency-by-id/:id", deleteCurrency);
router.get("/active-desactive-currency/:id", activeOrDesactiveCurrency);
module.exports = router;