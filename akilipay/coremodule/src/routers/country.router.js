const express = require("express");
const router = express.Router();

const { 
    createCountry, 
    updateCountry, 
    getAllCountry, 
    getCountryById, 
    getCountryByCurrencyId, 
    getCountryByCurrencyCode, 
    getCountryByCurrencyLabel, 
    activeOrDesactiveCountry,  
    deleteCountryById} = require("../controllers/address/country.controller");

router.post("/create-country", createCountry);
router.post("/update-country", updateCountry);
router.get("/get-all-country", getAllCountry);
router.get("/get-country-by-id/:id", getCountryById);
router.get("/get-country-by-currency-id/:idCurrency", getCountryByCurrencyId);
router.get("/get-country-by-currency-code/:code", getCountryByCurrencyCode);
router.get("/get-country-by-currency-label/:label", getCountryByCurrencyLabel);
router.get("/active-or-desactive-country/:id", activeOrDesactiveCountry);
router.get("/delete-country-by-id/:id", deleteCountryById);


module.exports = router;