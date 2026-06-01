const express = require("express");
const router = express.Router();
const {
	createProfile,
	getProfileById,
	updateProfile,
	getAllProfile,
	getProfileByUserId,
	deleteProfil,
	availableOrUnavailableProfil,
} = require("../controllers/users/profile.controller");
const { checkDuplicateEmail } = require("../middlewares/user.middleware");

router.post("/create-profile", checkDuplicateEmail, createProfile);
router.post("/update-profile", updateProfile);
router.get("/get-all-profile", getAllProfile);
router.get("/get-profile-by-id/:id", getProfileById);
router.get("/get-profile-by-userId/:id", getProfileByUserId);
router.get("/delete-profile/:id", deleteProfil);
router.get("/available-or-unavailable-profil/:id", availableOrUnavailableProfil);

module.exports = router;
