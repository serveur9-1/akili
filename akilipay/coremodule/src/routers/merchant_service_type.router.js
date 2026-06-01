const express = require("express");
const {
  createMerchantServiceType,
  updateMerchantServiceType,
  getAllMerchantServiceType,
  getMerchantServiceTypeById,
  deleteMerchantServiceTypeById,
  activeOrDesactiveMerchantServiceType,
  getAllMerchantServiceTypeByStatus,
  activeOrDesactiveMerchantServiceTypeById,
} = require("../controllers/merchant_service/merchant_service_type.controller");
const router = express.Router();

router.post("/create-merchant-service-type", createMerchantServiceType);
router.post("/update-merchant-service-type", updateMerchantServiceType);
router.get("/get-all-merchant-service-type", getAllMerchantServiceType);
router.get("/get-merchant-service-type-by-id/:id", getMerchantServiceTypeById);
router.get(
  "/delete-merchant-service-type-by-id/:id",
  deleteMerchantServiceTypeById
);
router.get(
  "/active-or-desactive-merchant-service-type-by-id/:id",
  activeOrDesactiveMerchantServiceTypeById
);
router.get(
  "/get-merchant-service-type-by-status/:status",
  getAllMerchantServiceTypeByStatus
);

module.exports = router;
