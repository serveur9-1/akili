const express = require("express");
const {
  activeOrDesactiveTransaction,
  deleteTransactionById,
  getTransactionByActiveOrDesactive,
  getTransactionById,
  getAllTransaction,
  createTransaction,
  updateTransaction,
  activeOrDesactiveTransactionById,
} = require("../controllers/transaction/transaction.controller");
const router = express.Router();

router.post("/create-transaction", createTransaction);
router.post("/update-transaction", updateTransaction);
router.get("/get-all-transaction", getAllTransaction);
router.get("/get-transaction-by-id/:id", getTransactionById);
router.get("/delete-transaction-by-id/:id", deleteTransactionById);
router.get( "/active-or-desactive-transaction-by-id/:id",activeOrDesactiveTransactionById);
router.get("/get-transaction-by-active-or-desactive/:status", getTransactionByActiveOrDesactive);

module.exports = router;
