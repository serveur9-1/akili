const express = require("express");
const {
  createMerchantType,
  updateMerchantType,
  getAllMerchantType,
  getMerchantTypeById,
  deleteMerchantTypeById,
  activeOrDesactiveMerchantType,
  getAllTypeMarchandByStatus,
  activeOrDesactiveMerchantTypeById,
} = require("../controllers/merchant/merchant_type.controller");
const router = express.Router();

router.post("/create-merchant-type", createMerchantType);
router.post("/update-merchant-type", updateMerchantType);
router.get("/get-all-merchant-type", getAllMerchantType);
router.get("/get-merchant-type-by-id/:id", getMerchantTypeById);
router.get("/delete-merchant-type-by-id/:id", deleteMerchantTypeById);
router.get(
  "/active-or-desactive-merchant-type-by-id/:id",
  activeOrDesactiveMerchantTypeById
);
router.get("/get-merchant-type-by-status/:status", getAllTypeMarchandByStatus);

module.exports = router;
