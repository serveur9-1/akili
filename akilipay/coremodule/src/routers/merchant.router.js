const express = require("express");
const {
  createMerchant,
  updateMerchant,
  getAllMerchant,
  getMerchantById,
  deleteMerchantById,
  activeOrDesactiveMerchant,
  getAllMarchandByStatus,
} = require("../controllers/merchant/merchant.controller");
const router = express.Router();

router.post("/create-merchant", createMerchant);
router.post("/update-merchant", updateMerchant);
router.get("/get-all-merchant", getAllMerchant);
router.get("/get-merchant-by-id/:id", getMerchantById);
router.get("/delete-merchant-by-id/:id", deleteMerchantById);
router.get("/active-or-desactive-merchant/:id", activeOrDesactiveMerchant);
router.get("/get-merchant-by-status/:status", getAllMarchandByStatus);

module.exports = router;
