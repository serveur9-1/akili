const express = require("express");
const {
  createPaymentMean,
  getPaymentMeanByActiveOrDesactive,
  activeOrDesactivePaymentMean,
  deletePaymentMeanById,
  getByIdPaymentMean,
  getAllPaymentMean,
  updatePaymentMean,
} = require("../controllers/transaction/payment_mean.controller");
const router = express.Router();

router.post("/create-payment-mean", createPaymentMean);
router.post("/update-payment-mean", updatePaymentMean);
router.get("/get-all-payment-mean", getAllPaymentMean);
router.get("/get-payment-mean-by-id/:id", getByIdPaymentMean);
router.get("/delete-payment-mean-by-id/:id", deletePaymentMeanById);
router.get(
  "/active-or-desactive-payment-mean-/:id",
  activeOrDesactivePaymentMean
);
router.get(
  "/get-payment-mean-by-status/:status",
  getPaymentMeanByActiveOrDesactive
);

module.exports = router;
