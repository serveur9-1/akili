const express = require("express");
const {
  createPaymentMode,
  updatePaymentMode,
  getAllPaymentMode,
  getPaymentModeById,
  deletePaymentModeById,
  activeOrDesactivePaymentMode,
  getPaymentModeByActiveOrDesactive,
  activeOrDesactivePaymentModeById,
} = require("../controllers/transaction/payment_mode.controller");
const router = express.Router();

router.post("/create-payment-mode", createPaymentMode);
router.post("/update-payment-mode", updatePaymentMode);
router.get("/get-all-payment-mode", getAllPaymentMode);
router.get("/get-payment-mode-by-id/:id", getPaymentModeById);
router.get("/delete-payment-mode-by-id/:id", deletePaymentModeById);
router.get(
  "/active-or-desactive-payment-mode-by-id/:id",
  activeOrDesactivePaymentModeById
);
router.get(
  "/get-payment-mode-by-status/:status",
  getPaymentModeByActiveOrDesactive
);

module.exports = router;
