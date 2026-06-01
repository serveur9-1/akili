const express = require("express");
const router = express.Router();
const {
	createAccount,
	updateAccount,
	getAccountByClientID,
	getAccountById,
	activeOrDesactiveAccount,
} = require("../controllers/account/account.controller");

router.post("/create-account", createAccount);
router.post("/update-account", updateAccount);
router.get("/get-account-by-id/:id", getAccountById);
router.get("/get-account-by-client-id/:id", getAccountByClientID);
router.get("/active-desactive-account/:id", activeOrDesactiveAccount);
