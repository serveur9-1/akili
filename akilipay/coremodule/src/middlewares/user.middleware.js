const { log } = require("winston");
const mongoose = require("mongoose");
const RoleModel = mongoose.model("Role");
const UserModel = mongoose.model("User");

checkDuplicateUsernameOrEmail = (req, res, next) => {
	console.log(req.body.username);
	console.log(req.body.email);
	// Username
	UserModel.findOne({
		username: req.body.username,
	}).exec((err, user) => {
		if (err) {
			res.status(500).send({ message: err });
			return;
		}

		if (user) {
			res
				.status(400)
				.send({ message: "Échec ! Le nom d'utilisateur est déjà utilisé !" });
			return;
		}

		// Email
		UserModel.findOne({
			email: req.body.email,
		}).exec((err, user) => {
			if (err) {
				res.status(500).send({ message: err });
				return;
			}

			if (user) {
				res
					.status(400)
					.send({ message: "Échec ! L'e-mail est déjà utilisé !" });
				return;
			}

			next();
		});
	});
};

checkDuplicateEmail = async (req, res, next) => {
	UserModel.findOne({
		email: req.body.email,
	}).exec((err, user) => {
		if (err) {
			res.status(500).send({ message: err });
			return;
		}

		if (user) {
			res.status(400).send({ message: "Échec ! L'e-mail est déjà utilisé !" });
			return;
		}

		next();
	});
};

checkDuplicateUsername = async (req, res, next) => {
	UserModel.findOne({
		username: req.body.username,
	}).exec((err, user) => {
		if (err) {
			res.status(500).send({ message: err });
			return;
		}

		if (user) {
			res
				.status(400)
				.send({ message: "Échec ! Le username est déjà utilisé !" });
			return;
		}

		next();
	});
};

checkDuplicateRolename = (req, res, next) => {
	console.log(req.body.name);
	// Username
	RoleModel.findOne({
		name: req.body.name,
	}).exec((err, user) => {
		if (err) {
			res.status(500).send({ message: err });
			return;
		}

		if (user) {
			res.status(400).send({ message: "Échec ! Ce nom  est déjà utilisé !" });
			return;
		}

		next();
	});
};

const verifySignUp = {
	checkDuplicateUsernameOrEmail,
	checkDuplicateRolename,
	//checkRolesExisted
	checkDuplicateUsername,
	checkDuplicateEmail,
};

module.exports = verifySignUp;
