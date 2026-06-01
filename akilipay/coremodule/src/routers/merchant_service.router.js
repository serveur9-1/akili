const express = require("express");
const {
  createMerchantService,
  updateMerchantService,
  getAllMerchantService,
  getMerchantServiceById,
  deletMerchantServiceById,
  activeOrDesactiveMerchantService,
  getMerchantServiceByStatus,
  activeOrDesactiveMerchantServiceById,
} = require("../controllers/merchant_service/merchant_service.controller");
const router = express.Router();

router.post("/create-merchant-service", createMerchantService);
router.post("/update-merchant-service", updateMerchantService);
router.get("/get-all-merchant-service", getAllMerchantService);
router.get("/get-merchant-service-by-id/:id", getMerchantServiceById);
router.get("/delete-merchant-service-by-id/:id", deletMerchantServiceById);
router.get(
  "/active-or-desactive-merchant-service-by-id/:id",
  activeOrDesactiveMerchantServiceById
);
router.get(
  "/get-merchant-service-by-status/:status",
  getMerchantServiceByStatus
);

module.exports = router;
