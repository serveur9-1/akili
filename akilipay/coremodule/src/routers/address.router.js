const express = require("express");
const { createAddress, updateAddress, getAllAddress, getAddressById, activateOrDesactivateAddress, deleteAddress } = require("../controllers/address/address.controller");
const router = express.Router();


router.post("/create-address", createAddress);
router.post("/update-address", updateAddress);
router.get("/get-all-address", getAllAddress);
router.get("/get-address-by-id/:id", getAddressById);
router.get("/active-or-desactive-address/:id", activateOrDesactivateAddress);
router.get("/delete-address-by-id/:id", deleteAddress);


module.exports = router;