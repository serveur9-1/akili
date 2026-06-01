const { reject, respond } = require("../../helpers");
const mongoose = require("mongoose");
const { retry } = require("async");
const { hashPassword } = require("../../models/utils/function.utils");
const RoleModel = mongoose.model("Role");
const ProfilModel = mongoose.model("Profil");
const UserModel = mongoose.model("User");

module.exports.createProfile = async (req, res, next) => {
	let { firstname, lastname, email, idCaisse, idRole, idAgence } = req.body;

	if (email === "" || email === null || email === undefined)
		return reject(res, "l'email est obligatoire");
	if (idRole === "" || idRole === null || idRole === undefined)
		return reject(res, "Le rôle est obligatoire");
	if (idAgence === "" || idAgence === null || idAgence === undefined)
		return reject(res, "l'agence est obligatoire");
	if (firstname === "" || firstname === null || firstname === undefined)
		return reject(res, "le nom est obligatoire");
	if (lastname === "" || lastname === null || lastname === undefined)
		return reject(res, "le prénom est obligatoire");

	try {
		let newUser = new UserModel();
		let profile = new ProfilModel();

		profile.idUser = newUser._id;
		newUser.email = email;
		newUser.type = "EMPLOYER";
		newUser.password = hashPassword("123");
		await newUser.save();

		profile.firstname = firstname;
		profile.lastname = lastname;
		profile.idRole = idRole;
		profile.idCaisse = idCaisse ? idCaisse : null;
		profile.idAgence = idAgence;

		console.log(profile);

		await profile.save();

		return res.json({
			status: true,
			message: "Le profil a été crée avec succès",
		});
	} catch (error) {
		return reject(res, "Une erreur est survenue pendant la création du profil");
	}
};

module.exports.updateProfile = async (req, res, next) => {
	let { id, firstname, username, lastname, email, idCaisse, idRole, idAgence } =
		req.body;

	if (email === "" || email === null || email === undefined)
		return reject(res, "l'email est obligatoire");
	if (idRole === "" || idRole === null || idRole === undefined)
		return reject(res, "Le rôle est obligatoire");
	if (idAgence === "" || idAgence === null || idAgence === undefined)
		return reject(res, "l'agence est obligatoire");
	if (firstname === "" || firstname === null || firstname === undefined)
		return reject(res, "le nom est obligatoire");
	if (lastname === "" || lastname === null || lastname === undefined)
		return reject(res, "le prénom est obligatoire");
	try {
		const updateProfile = await ProfilModel.findOne({
			_id: mongoose.Types.ObjectId(id),
		});
		if (!updateProfile) return reject(res, " Le profile  est introuvable !");

		const userProfil = await UserModel.findOne({
			_id: mongoose.Types.ObjectId(updateProfile?.idUser),
		});

		if (!userProfil || userProfil === null) {
			return res.json({
				status: false,
				message: "L'utilisateur est inconnu ou inexistant",
			});
		}

		userProfil.email = email;
		userProfil.username = username;
		await userProfil.save();

		updateProfile.firstname = firstname;
		updateProfile.lastname = lastname;
		updateProfile.idRole = idRole;
		updateProfile.idAgence = idAgence;
		updateProfile.idCaisse = idCaisse;

		await updateProfile.save();

		return res.json({
			status: true,
			message: "Le profil a été modifié avec succès",
		});
	} catch (error) {
		return reject(
			res,
			"Une erreur est survenue pendant la modification du profil"
		);
	}
};

module.exports.getAllProfile = async (req, res, next) => {
	try {
		const profiles = await ProfilModel.find()
			.populate("idUser")
			.populate("idRole")
			.populate("idAgence")
			.populate("idCaisse");
		return respond(res, profiles);
	} catch (error) {
		return reject(
			res,
			"Une erreur est survenue pendant la recuperation des profils"
		);
	}
};

module.exports.getProfileById = async (req, res, next) => {
	const id = req.params.id;
	if (!id || id === "") return reject(res, "l'id est vide ou inexistant");

	try {
		const profil = await ProfilModel.findOne({ _id: id })
			.populate("idUser")
			.populate("idRole")
			.populate("idAgence")
			.populate("idCaisse");

		if (profil === null) {
			return res.json({
				status: false,
				message: "Le profil est inconnu ou inexistant",
			});
		}
		return respond(res, profil);
	} catch (error) {
		return reject(
			res,
			"une erreur s'est produite pendant la recupération du profil"
		);
	}
};

module.exports.getProfileByUserId = async (req, res, next) => {
	if (!req.params.id || req.params.id === "" || req.params.id === null) {
		return res.json({
			status: false,
			message: "L'identifiant est inconnu ou inexistant",
		});
	}
	try {
		const profil = await ProfilModel.findOne({ idUser: req.params.id })
			.populate("idUser")
			.populate("idRole")
			.populate("idAgence")
			.populate("idCaisse");

		if (profil === null) {
			return res.json({
				status: false,
				message: "Le profil est inconnu ou inexistant",
			});
		}
		return res.json({
			status: true,
			data: profil,
		});
	} catch (error) {
		return reject(
			res,
			"une erreur s'est produite pendant la recupération du profil"
		);
	}
};

module.exports.deleteProfil = async (req, res) => {
	try {
		ProfilModel.findByIdAndRemove(req.params.id, (err, doc) => {
			if (!err) {
				return res.json({
					status: true,
					message: "Suppression effectuée avec succes.",
				});
			} else {
				return res.json({
					status: false,
					message: "Une erreur est survenu pendant la suppression",
				});
			}
		});
	} catch (e) {
		return res.json({
			status: false,
			message: "Une erreur est survenue pendant la suppression",
		});
	}
};
