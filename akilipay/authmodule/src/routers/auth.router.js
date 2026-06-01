const express = require("express");
const router = express.Router();

const {getMerchandType,createUsers} = require("../controllers/users/user.management.controller");
const {authenticate} = require("../controllers/users/auth.controller");

const verifyToken = require("../middlewares/verifyToken");



router.get("/get-merchand-type", getMerchandType);

router.post("/create-user",createUsers);
//Utilisateurs*

router.post("/auth/generate-token",authenticate);
/*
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
router.post("/update-role", updateRole);*/

module.exports = router;
