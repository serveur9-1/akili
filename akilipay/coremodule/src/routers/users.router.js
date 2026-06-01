const express = require("express");
const router = express.Router();

const {
	createUser,
	createRole,
	getUserById,
	getRoleById,
	changeUsername,
	changePassword,
	activeOrDesactiveUser,
	getAllUsersByType,
	getAllUsersByStatus,
	getAllUsers,
	getAllRoleByStatus,
	getAllRoles,
	updateRole,
	updatePasswordInFirstConnection,
	authenticate,
	logout,
} = require("../controllers/users/user.controller");
const verifySignUp = require("../middlewares/user.middleware");
const verifyToken = require("../middlewares/verifyToken");

const {
	createProfile,
	getProfileById,
	updateProfile,
	getAllProfile,
	getProfileByUserId,
	deleteProfil,
	availableOrUnavailableProfil,
} = require("../controllers/users/profile.controller");



const {
	createMerchant,
	updateMerchant,
	getAllMerchant,
	getMerchantById,
	deleteMerchantById,
	activeOrDesactiveMerchant,
	getAllMarchandByStatus,
  } = require("../controllers/merchant/merchant.controller");



  const {
	createSubscription,
	updateSubscription,
	getAllSubscription,
	getSubscriptionById,
	deleteSubscriptionById,
	activeOrDesactiveSubscription,
	getSubscriptionByStatus,
	activeOrDesactiveSubscriptionById,
  } = require("../controllers/subscription/subscription.controller");

//Utilisateurs
router.post("/create-user",createUser,createProfile,createMerchant);

router.post("/authenticate", authenticate);
router.get("/logout", logout);
router.get("/get-all-users", getAllUsers);
router.get("/get-user-by-id/:id", getUserById);
router.post("/change-username", changeUsername);
router.post("/change-password", changePassword);
router.get("/active-descative-user/:id", activeOrDesactiveUser);
router.get("/get-all-user-by-type/:type", getAllUsersByType);
router.get("/get-user-by-status/:status", getAllUsersByStatus);
router.post(
	"/update-password-in-firstConnetion",
	updatePasswordInFirstConnection
);

//Rôles
router.get("/get-all-roles", getAllRoles);
router.get("/get-role-by-status/:status", getAllRoleByStatus);
router.get("/get-role-by-id/:id", getRoleById);
router.post("/create-role", verifySignUp.checkDuplicateRolename, createRole);
router.post("/update-role", updateRole);

module.exports = router;
