const express = require("express");
const router = express.Router();

const {createConnexion,getTransactionForPaymentPlateforme} = require("../controllers/settings/connexion.controller");
const {createmnotransaction,validateMnoTransaction} = require("../controllers/transaction/transaction.controller");

const verifyToken = require("../middlewares/verifyToken");



router.post("/create-mno/transactions",createmnotransaction, createConnexion);
router.post("/submit-mno-waitly/transactions", validateMnoTransaction);

router.get("/get-mno/transactions/:id",getTransactionForPaymentPlateforme);

module.exports = router;
